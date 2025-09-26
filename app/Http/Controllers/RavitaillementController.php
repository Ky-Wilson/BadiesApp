<?php

namespace App\Http\Controllers;

use App\Models\Magasin;
use App\Models\Product;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use App\Models\Ravitaillement;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\DetailsRavitaillement;
use Illuminate\Support\Facades\Validator;

class RavitaillementController extends Controller
{
    public function index(Request $request){
        $user = Auth::user();
        $userRole = $user->role->name;
        $magasins = Magasin::where('status', '1')->get();

        // Construction de la requête de base pour les ravitaillements
        $ravitaillementsQuery = Ravitaillement::query();

        if ($userRole !== 'Administrateur') {
            $ravitaillementsQuery->where('magasin_id', $user->magasin_id);
            $fournisseurs = Fournisseur::where('magasin_id', $user->magasin_id)->get();
        } else {
            // Pour l'administrateur, appliquer le filtre par magasin si spécifié
            if ($request->filled('magasin_id')) {
                $ravitaillementsQuery->where('magasin_id', $request->magasin_id);
                $fournisseurs = Fournisseur::where('magasin_id', $request->magasin_id)->get();
            } else {
                $fournisseurs = Fournisseur::get();
            }
        }

        $ravitaillements = $ravitaillementsQuery->get();
    
        return view('ravitaillements.index', compact('ravitaillements', 'magasins', 'fournisseurs'));
    }

    public function edit($id)
    {
        $ravitaillement = Ravitaillement::findOrFail($id);
        return view('ravitaillements.edit', compact('ravitaillement'));
    }

    public function store(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $user = Auth::user();
        
        // Déterminer le magasin_id
        if ($user->role->name === 'Administrateur') {
            // L'administrateur peut spécifier un magasin ou utiliser le sien par défaut
            $magasinId = $request->magasin_id ?? $user->magasin_id;
            if (!$magasinId) {
                return response()->json(['error' => 'Magasin requis pour créer un ravitaillement'], 400);
            }
        } else {
            // Les autres utilisateurs utilisent leur magasin
            if (!$user->magasin) {
                return response()->json(['error' => 'Utilisateur sans magasin assigné'], 400);
            }
            $magasinId = $user->magasin->id;
        }

        $validator = Validator::make($request->all(), [
            'matricule_vehicule' => 'required|string|max:255',
            'nom_chauffeur' => 'required|string|max:255',
            'contact_chauffeur' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_ravitaillement' => 'required',
            'montant_total' => 'required|numeric|min:0',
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
            $ravitaillement = Ravitaillement::create([
                'reference' => 'RAV-' . time(),
                'user_id' => $user->id,
                'magasin_id' => $magasinId,
                'montant_total' => $request->montant_total,
                'date' => $request->date_ravitaillement,
                'matricule_vehicule' => $request->matricule_vehicule,
                'status' => 'Validé',
                'destination' => $request->destination,
                'nom_chauffeur' => $request->nom_chauffeur,
                'contact_chauffeur' => $request->contact_chauffeur,
            ]);
            
            foreach ($request->products as $product) {
                DetailsRavitaillement::create([
                    'ravitaillement_id' => $ravitaillement->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                ]);

                $productModel = Product::find($product['product_id']);

                if ($productModel) {
                    $productModel->decrement('quantity', $product['quantity']);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Ravitaillement enregistré avec succès', 'ravitaillement' => $ravitaillement], 200);
           
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function update(Request $request, $id)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $user = Auth::user();
        
        // Vérifier l'accès au ravitaillement
        $ravitaillement = Ravitaillement::findOrFail($id);
        if ($user->role->name !== 'Administrateur' && $ravitaillement->magasin_id !== $user->magasin_id) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        $validator = Validator::make($request->all(), [
            'matricule_vehicule' => 'required|string|max:255',
            'nom_chauffeur' => 'required|string|max:255',
            'contact_chauffeur' => 'required|string|max:255',
            'destination' => 'required|string|max:255',
            'date_ravitaillement' => 'required',
            'montant_total' => 'required|numeric|min:0',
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
            foreach ($ravitaillement->details as $detail) {
                $productModel = Product::find($detail->product_id);
                if ($productModel) {
                    $productModel->increment('quantity', $detail->quantity);
                }
            }

            $ravitaillement->details()->delete();

            // Mettre à jour le ravitaillement
            $ravitaillement->update([
                'matricule_vehicule' => $request->matricule_vehicule,
                'nom_chauffeur' => $request->nom_chauffeur,
                'contact_chauffeur' => $request->contact_chauffeur,
                'destination' => $request->destination,
                'date' => $request->date_ravitaillement,
                'montant_total' => $request->montant_total,
            ]);

            // Ajouter les nouveaux produits
            foreach ($request->products as $product) {
                DetailsRavitaillement::create([
                    'ravitaillement_id' => $ravitaillement->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                ]);

                $productModel = Product::find($product['product_id']);
                if ($productModel) {
                    $productModel->decrement('quantity', $product['quantity']);
                }
            }

            DB::commit();
            return response()->json(['message' => 'Ravitaillement mis à jour avec succès', 'ravitaillement' => $ravitaillement], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function destroy($id)
    {
        $user = Auth::user();
        $ravitaillement = Ravitaillement::findOrFail($id);
        
        // Vérifier l'accès au ravitaillement
        if ($user->role->name !== 'Administrateur' && $ravitaillement->magasin_id !== $user->magasin_id) {
            return redirect()->back()->with('error', 'Accès non autorisé');
        }

        $ravitaillement->delete();
        return redirect()->back()->with('success', 'Ravitaillement supprimé avec succès.');
    }
}