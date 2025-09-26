<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use App\Models\Product;
use App\Models\Purchases;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use App\Models\PurchasesDetail;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class PurchaseController extends Controller
{
    public function purchaseList(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role->name;
        $magasins = Magasin::where('status', '1')->get();

        // Construction de la requête de base pour les achats
        $purchasesQuery = Purchases::query();

        // Filtrage par rôle utilisateur
        if ($userRole !== 'Administrateur') {
            $purchasesQuery->where('magasin_id', $user->magasin_id);
        } else {
            // Pour l'administrateur, vérifier s'il y a un magasin actif en session
            $activeStoreId = session('active_store');
            if ($activeStoreId) {
                $purchasesQuery->where('magasin_id', $activeStoreId);
            }
        }

        // Filtrage supplémentaire par magasin si spécifié dans la requête
        if ($request->filled('magasin_id') && $userRole === 'Administrateur') {
            $purchasesQuery->where('magasin_id', $request->magasin_id);
        }

        // Filtrage par fournisseur si spécifié
        if ($request->filled('fournisseur_id')) {
            $purchasesQuery->where('fournisseur_id', $request->fournisseur_id);
        }

        // Filtrage par date si spécifiée
        if ($request->filled('date_from')) {
            $purchasesQuery->whereDate('created_at', '>=', $request->date_from);
        }
        
        if ($request->filled('date_to')) {
            $purchasesQuery->whereDate('created_at', '<=', $request->date_to);
        }

        // Filtrage par référence si spécifiée
        if ($request->filled('reference')) {
            $purchasesQuery->where('reference', 'LIKE', '%' . $request->reference . '%');
        }

        // Récupération des achats avec pagination
        $purchases = $purchasesQuery->with(['magasin', 'fournisseur', 'user'])
                                   ->orderBy('created_at', 'DESC')
                                   ->paginate(10);

        // Construction de la requête pour les fournisseurs
        $fournisseursQuery = Fournisseur::where('status', '1');
        if ($userRole !== 'Administrateur') {
            $fournisseursQuery->where('magasin_id', $user->magasin_id);
        } else {
            $activeStoreId = session('active_store');
            if ($activeStoreId) {
                $fournisseursQuery->where('magasin_id', $activeStoreId);
            }
        }
        $fournisseurs = $fournisseursQuery->get();

        // Si c'est une requête AJAX, retourner seulement le contenu de la table
        if ($request->ajax()) {
            return view('purchases.partials.purchases-table', compact('purchases'))->render();
        }

        return view('purchases.index', compact('purchases', 'magasins', 'fournisseurs'));
    }

    public function filterPurchases(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        // Construction de la requête de base
        $query = Purchases::with(['magasin', 'fournisseur', 'user']);

        // Filtrage par rôle utilisateur
        if ($userRole !== 'Administrateur') {
            $query->where('magasin_id', $user->magasin_id);
        } else {
            // Pour l'administrateur, vérifier s'il y a un magasin actif
            $activeStoreId = session('active_store');
            if ($activeStoreId) {
                $query->where('magasin_id', $activeStoreId);
            }
        }

        // Filtres supplémentaires
        if ($request->filled('magasin_id') && $userRole === 'Administrateur') {
            $query->where('magasin_id', $request->magasin_id);
        }

        if ($request->filled('fournisseur_id')) {
            $query->where('fournisseur_id', $request->fournisseur_id);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('date_from')) {
            $query->whereDate('created_at', '>=', $request->date_from);
        }

        if ($request->filled('date_to')) {
            $query->whereDate('created_at', '<=', $request->date_to);
        }

        if ($request->filled('reference')) {
            $query->where('reference', 'LIKE', '%' . $request->reference . '%');
        }

        if ($request->filled('montant_min')) {
            $query->where('montant_total', '>=', $request->montant_min);
        }

        if ($request->filled('montant_max')) {
            $query->where('montant_total', '<=', $request->montant_max);
        }

        $purchases = $query->orderBy('created_at', 'DESC')->paginate(10);

        if ($request->ajax()) {
            return view('purchases.partials.purchases-table', compact('purchases'))->render();
        }

        return back()->with(compact('purchases'));
    }

    public function setActiveStore(Request $request)
    {
        $request->validate([
            'magasin_id' => 'required|exists:magasins,id'
        ]);

        // Vérifier que l'utilisateur est administrateur
        if (Auth::user()->role->name !== 'Administrateur') {
            return response()->json(['error' => 'Non autorisé'], 403);
        }

        session(['active_store' => $request->magasin_id]);

        return response()->json(['success' => 'Magasin actif défini']);
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        if (!Auth::check()) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $validator = Validator::make($request->all(), [
            'montant_total' => 'required|numeric|min:0',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'magasin_id' => 'nullable|exists:magasins,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|integer|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            // Déterminer le magasin_id selon le rôle
            $magasinId = $user->role->name === 'Administrateur' 
                ? ($request->magasin_id ?? session('active_store') ?? $user->magasin_id)
                : $user->magasin_id;

            $purchase = Purchases::create([
                'reference' => 'CMD-' . time(),
                'fournisseur_id' => $request->fournisseur_id ?? null,
                'user_id' => $user->id,
                'magasin_id' => $magasinId,
                'montant_total' => $request->montant_total,
                'status' => 'Validé',
            ]);
            
            foreach ($request->products as $product) {
                PurchasesDetail::create([
                    'purchases_id' => $purchase->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                ]);

                $productModel = Product::find($product['product_id']);
                if ($productModel) {
                    $productModel->increment('quantity', $product['quantity']);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Commande enregistrée avec succès', 'purchase' => $purchase], 200);
           
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function edit($id)
    {
        $user = Auth::user();
        $userRole = $user->role->name;
        $magasins = Magasin::where('status', '1')->get();

        $purchase = Purchases::findOrFail($id);

        // Vérifier les droits d'accès
        if ($userRole !== 'Administrateur' && $purchase->magasin_id !== $user->magasin_id) {
            abort(403, 'Accès non autorisé à cette commande.');
        }

        $fournisseursQuery = Fournisseur::where('status', '1');
        if ($userRole !== 'Administrateur') {
            $fournisseursQuery->where('magasin_id', $user->magasin_id);
        } else {
            $activeStoreId = session('active_store');
            if ($activeStoreId) {
                $fournisseursQuery->where('magasin_id', $activeStoreId);
            }
        }
        $fournisseurs = $fournisseursQuery->get();

        return view('purchases.edit', compact('purchase', 'magasins', 'fournisseurs'));
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }
    
        $user = Auth::user();
        $purchase = Purchases::findOrFail($id);

        // Vérifier les droits d'accès
        if ($user->role->name !== 'Administrateur' && $purchase->magasin_id !== $user->magasin_id) {
            return response()->json(['error' => 'Accès non autorisé à cette commande'], 403);
        }
    
        $validator = Validator::make($request->all(), [
            'montant_total' => 'required|numeric|min:0',
            'fournisseur_id' => 'nullable|exists:fournisseurs,id',
            'products' => 'required|array',
            'products.*.product_id' => 'required|integer|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);
        
        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }
    
        DB::beginTransaction();
        try {
            // Restaurer les quantités des anciens produits
            foreach ($purchase->details as $detail) {
                $productModel = Product::find($detail->product_id);
                if ($productModel) {
                    $productModel->decrement('quantity', $detail->quantity);
                }
            }
    
            // Supprimer les anciens détails
            $purchase->details()->delete();
    
            // Mettre à jour la commande
            $purchase->update([
                'fournisseur_id' => $request->fournisseur_id ?? null,
                'montant_total' => $request->montant_total,
            ]);
    
            // Ajouter les nouveaux produits
            foreach ($request->products as $product) {
                PurchasesDetail::create([
                    'purchases_id' => $purchase->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                ]);
    
                $productModel = Product::find($product['product_id']);
                if ($productModel) {
                    $productModel->increment('quantity', $product['quantity']);
                }
            }
    
            DB::commit();
            return response()->json(['message' => 'Commande mise à jour avec succès', 'purchase' => $purchase], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $purchase = Purchases::findOrFail($id);

        // Vérifier les droits d'accès
        if ($user->role->name !== 'Administrateur' && $purchase->magasin_id !== $user->magasin_id) {
            return redirect()->back()->with('error', 'Accès non autorisé à cette commande.');
        }

        DB::beginTransaction();
        try {
            // Restaurer les quantités en stock avant suppression
            foreach ($purchase->details as $detail) {
                $productModel = Product::find($detail->product_id);
                if ($productModel) {
                    $productModel->decrement('quantity', $detail->quantity);
                }
            }

            $purchase->delete();
            DB::commit();

            return redirect()->back()->with('success', 'Achat supprimé avec succès.');
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with('error', 'Erreur lors de la suppression: ' . $e->getMessage());
        }
    }
}