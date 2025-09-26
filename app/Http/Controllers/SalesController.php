<?php

namespace App\Http\Controllers;

use App\Exports\SalesExport;
use App\Models\Sale;
use App\Models\Product;
use App\Models\Category;
use Carbon\Carbon;
use App\Models\SalesDetail;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\Validator;

class SalesController extends Controller
{
    public function searchProducts(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        $query = $request->input('query');
        if ($userRole !== 'Administrateur') {
            $products = Product::where('status', '1')->where('magasin_id', $user->magasin_id)->where('quantity', '>', 0)->where('name', 'LIKE', "%{$query}%")
                ->orWhere('barcode', 'LIKE', "%{$query}%")
                ->get();
        } else {
            $products = Product::where('status', '1')->where('name', 'LIKE', "%{$query}%")->where('quantity', '>', 0)
                ->orWhere('barcode', 'LIKE', "%{$query}%")
                ->get();
        }

        return response()->json($products);
    }

    public function searchSales(Request $request)
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        $query = $request->input('query');
        if ($userRole !== 'Administrateur') {
            $sales = Sale::where('status', 'terminé')->where('magasin_id', $user->magasin_id)->where('reference', 'LIKE', "%{$query}%")
                ->with('details.product')
                ->get();
        } else {
            $sales = Sale::where('reference', 'LIKE', "%{$query}%")
                ->with('details.product')
                ->get();
        }

        return response()->json($sales);
    }

    public function getProduct($id)
    {
        $user = Auth::user();
        $userRole = $user->role->name;
        $product = Product::where('status', '1')->where('magasin_id', $user->magasin_id)->find($id);

        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }

        return response()->json($product);
    }

    public function searchByBarcode(Request $request)
    {
        $user = Auth::user();

        $barcode = $request->query('barcode');
        if (empty($barcode)) {
            return response()->json(['message' => 'Code-barres non fourni'], 400);
        }
        
        $product = Product::where('status', '1')
                        ->where('magasin_id', $user->magasin_id)
                        ->where('barcode', $barcode)
                        ->select('id', 'name', 'price', 'quantity', 'barcode', 'image')
                        ->first();
        
        if (!$product) {
            return response()->json(['message' => 'Produit non trouvé'], 404);
        }
        
        if ($product->quantity <= 0) {
            return response()->json(['message' => 'Stock épuisé pour ce produit'], 400);
        }
        
        return response()->json($product);
    }

    public function pos()
    {
        $user = Auth::user();
        $userRole = $user->role->name;

        if ($userRole === 'Administrateur') {
            $activeStoreId = session('active_store');
            
            if ($activeStoreId) {
                $sales = Sale::where('status', 'terminé')
                             ->where('payment_status', 'payé')
                             ->where('magasin_id', $activeStoreId)
                             ->orderBy('created_at','DESC')
                             ->paginate(5);
            } else {
                $sales = Sale::where('status', 'terminé')
                             ->where('payment_status', 'payé')
                             ->orderBy('created_at','DESC')
                             ->paginate(5);
            }
        } else {
            $sales = Sale::where('status', 'terminé')
                         ->where('payment_status', 'payé')
                         ->where('user_id', $user->id)
                         ->orderBy('created_at','DESC')
                         ->paginate(5);
        }
        
        $sales_pause = Sale::where('status', 'en pause')
                           ->where('payment_status', 'non payé')
                           ->where('user_id', $user->id)
                           ->orderBy('created_at','DESC')
                           ->paginate(5);
        
        return view('sales.pos', compact('sales', 'sales_pause'));
    }

    public function salesList()
    {
        $user = auth()->user();
        $userRole = $user->role->name;

        if (!$user) {
            abort(403, 'Utilisateur non authentifié.');
        }

        if ($userRole === 'Caissiere') {
            $sales = Sale::where('user_id', $user->id)
                         ->whereDate('created_at', Carbon::today())
                         ->orderBy('created_at', 'DESC')
                         ->paginate(10);
        } elseif ($userRole === 'Administrateur') {
            $activeStoreId = session('active_store');
            
            if ($activeStoreId) {
                $sales = Sale::where('magasin_id', $activeStoreId)
                             ->orderBy('created_at', 'DESC')
                             ->paginate(10);
            } else {
                $sales = Sale::orderBy('created_at', 'DESC')
                             ->paginate(10);
            }
        } else {
            $sales = Sale::where('user_id', $user->id)
                         ->orderBy('created_at', 'DESC')
                         ->paginate(10);
        }

        return view('sales.list', compact('sales'));
    }

    public function searchSale(Request $request)
    {
        $user = auth()->user();
        $userRole = $user->role->name;
        
        $query = Sale::query();

        // Appliquer les filtres de rôle et de magasin
        if ($userRole === 'Caissiere') {
            $query->where('user_id', $user->id)
                  ->whereDate('created_at', Carbon::today());
        } elseif ($userRole === 'Administrateur') {
            $activeStoreId = session('active_store');
            
            if ($activeStoreId) {
                $query->where('magasin_id', $activeStoreId);
            }
        } else {
            $query->where('user_id', $user->id);
        }

        // Appliquer les filtres de recherche
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
        }

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $sales = $query->orderByDesc('created_at')->paginate(10);

        return view('sales.list', compact('sales'));
    }

    /*public function salesReturns()
    {
        $user = auth()->user();
        $userRole = $user->role->name;

        if (!$user) {
            abort(403, 'Utilisateur non authentifié.');
        }

        $query = Sale::where('status', 'retourné');

        if ($userRole === 'Administrateur') {
            $activeStoreId = session('active_store');
            
            if ($activeStoreId) {
                $query->where('magasin_id', $activeStoreId);
            }
        } else {
            $query->where('user_id', $user->id);
        }

        $sales = $query->paginate(10);

        return view('sales.return', compact('sales'));
    }*/
public function salesReturns()
{
    $user = auth()->user();
    $userRole = $user->role->name;

    if (!$user) {
        abort(403, 'Utilisateur non authentifié.');
    }

    // Debug: Vérifier les valeurs
    \Log::info('User ID: ' . $user->id);
    \Log::info('User Role: ' . $userRole);
    \Log::info('User Magasin ID: ' . ($user->magasin_id ?? 'null'));
    \Log::info('Active Store Session: ' . (session('active_store') ?? 'null'));

    $query = Sale::where('status', 'retourné');

    if ($userRole === 'Administrateur') {
        $activeStoreId = session('active_store');
        
        if ($activeStoreId) {
            \Log::info('Filtering by active store: ' . $activeStoreId);
            $query->where('magasin_id', $activeStoreId);
        } else {
            \Log::info('No active store selected, showing all returns');
        }
    } else {
        // Pour les autres rôles, utiliser le magasin_id de l'utilisateur
        if ($user->magasin_id) {
            \Log::info('Filtering by user magasin_id: ' . $user->magasin_id);
            $query->where('magasin_id', $user->magasin_id);
        }
        
        // Optionnel: filtrer aussi par user_id pour plus de sécurité
        $query->where('user_id', $user->id);
    }

    $sales = $query->orderBy('created_at', 'desc')->paginate(10);
    
    // Debug: Afficher les résultats
    \Log::info('Number of sales found: ' . $sales->count());
    foreach ($sales as $sale) {
        \Log::info('Sale ID: ' . $sale->id . ', Magasin ID: ' . $sale->magasin_id . ', Reference: ' . $sale->reference);
    }

    return view('sales.return', compact('sales'));
}

public function filterReturns(Request $request)
{
    $user = auth()->user();
    $userRole = $user->role->name;

    $query = Sale::where('status', 'retourné')
        ->with(['user', 'details.product']);

    // Appliquer les mêmes filtres que dans salesReturns()
    if ($userRole === 'Administrateur') {
        $activeStoreId = session('active_store');
        
        if ($activeStoreId) {
            $query->where('magasin_id', $activeStoreId);
        }
    } else {
        if ($user->magasin_id) {
            $query->where('magasin_id', $user->magasin_id);
        }
        $query->where('user_id', $user->id);
    }
        
    // Appliquer les filtres de recherche
    if ($request->filled('date')) {
        $query->whereDate('created_at', $request->date);
    }
    
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }
    
    if ($request->filled('reference')) {
        $query->where('reference', 'like', '%' . $request->reference . '%');
    }
    
    $sales = $query->orderBy('created_at', 'desc')->paginate(15);
    
    if ($request->ajax()) {
        return view('sales.partials.sales-returns-table', compact('sales'))->render();
    }
    
    return back();
}

    public function storePayment(Request $request)
    {
        if (!Auth::check()) {
            return response()->json(['error' => 'Utilisateur non authentifié'], 401);
        }

        $user = Auth::user();

        if (!$user->magasin) {
            return response()->json(['error' => 'L\'administrateur ne peut pas effectuer de vente.'], 400);
        }

        $validator = Validator::make($request->all(), [
            'montant_total' => 'required|numeric|min:0',
            'montant_paiement' => 'required|numeric|min:0',
            'payment_method' => 'required|string|in:espece,orange_money,wave,mtn_momo',
            'products' => 'required|array|min:1',
            'products.*.product_id' => 'required|integer|exists:products,id',
            'products.*.quantity' => 'required|integer|min:1',
            'products.*.price' => 'required|numeric|min:0',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        DB::beginTransaction();
        try {
            $montant_due = $request->montant_paiement - $request->montant_total;
            $payment_status = $montant_due <= 0 ? 'payé' : 'non payé';
            $saleCount = Sale::count() + 1;

            $code = strtoupper(substr($user->magasin->name, 0, 1)) . 
                    strtoupper(substr($user->nom, 0, 1)) . 
                    substr($user->prenom, 0, 1) . 
                    sprintf('%04d', $saleCount);

            $sale = Sale::create([
                'reference' => $code,
                'user_id' => $user->id,
                'magasin_id' => $user->magasin->id,
                'montant_total' => $request->montant_total,
                'montant_paiement' => $request->montant_paiement,
                'montant_due' => $montant_due,
                'status' => 'terminé',
                'payment_status' => $payment_status,
            ]);

            $productIds = collect($request->products)->pluck('product_id')->toArray();
            $productsData = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($request->products as $product) {
                $productData = $productsData[$product['product_id']] ?? null;

                if (!$productData || $productData->quantity < $product['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit ID: {$product['product_id']}");
                }

                SalesDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                    'gain' => ($product['price'] - $productData->wholesale_price ) * $product['quantity'],
                ]);

                $productData->decrement('quantity', $product['quantity']);
            }

            DB::commit();
            return response()->json(['message' => 'Paiement enregistré avec succès', 'sale' => $sale], 200);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function storeReturn(Request $request)
    {
        $request->validate([
            'sale_id' => 'required|exists:sales,id',
            'notes' => 'nullable|string|max:255',
        ]);

        DB::beginTransaction();
        try {
            $sale = Sale::with('details.product')->findOrFail($request->sale_id);
            if ($sale->status === 'retourné') {
                return response()->json(['error' => 'Cette commande est déjà retournée.'], 400);
            }
            $sale->update([
                'status' => 'retourné',
                'payment_status' => 'non payé',
            ]);
            foreach ($sale->details as $detail) {
                if ($detail->product) {
                    $detail->product->decrement('quantity', $detail->quantity);
                }
            }

            DB::commit();
            return response()->json(['success' => 'Retour enregistré avec succès.'], 200);

        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['error' => 'Une erreur est survenue: ' . $e->getMessage()], 500);
        }
    }

    public function getSaleDetails(Request $request)
    {
        $saleId = $request->input('sale_id');
        
        $sale = Sale::find($saleId);
        if (!$sale) {
            return response()->json(['error' => 'Vente introuvable'], 404);
        }

        $saleDetails = SalesDetail::where('sale_id', $saleId)
            ->join('products', 'sales_details.product_id', '=', 'products.id')
            ->select('products.name as product_name', 'sales_details.quantity', 'sales_details.price')
            ->get();

        return response()->json($saleDetails);
    }

   /* public function filterReturns(Request $request)
    {
        $query = Sale::where('type', 'retour')
            ->with(['user', 'details.product']);
            
        if ($request->filled('date')) {
            $query->whereDate('created_at', $request->date);
        }
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        if ($request->filled('reference')) {
            $query->where('reference', 'like', '%' . $request->reference . '%');
        }
        
        $sales = $query->orderBy('created_at', 'desc')->paginate(15);
        
        if ($request->ajax()) {
            return view('sales.partials.sales-returns-table', compact('sales'))->render();
        }
        
        return back();
    }*/

    public function approveReturn(Request $request, $id)
    {
        $return = Sale::where('id', $id)
            ->where('status', 'retourné')
            ->first();
            
        if (!$return) {
            return redirect()->back()->with(['error' => 'Retour non trouvé']);
        }
        
        $return->status = 'terminé';
        $return->save();
        return redirect()->back()->with('success', 'Vente retournée avec succès.');
    }

    public function cancelReturn(Request $request, $id)
    {
        $return = Sale::where('id', $id)
            ->where('status', 'retourné')
            ->with('details.product')
            ->first();
            
        if (!$return) {
            return redirect()->back()->with(['error' => 'Retour non trouvé']);
        }
        
        DB::beginTransaction();
        
        try {
            $return->status = 'annulé';
            $return->save();
            
            foreach ($return->details as $detail) {
                if ($detail->product) {
                    $detail->product->increment('quantity', $detail->quantity);
                }
            }
            
            DB::commit();
            
            return redirect()->back()->with(['success' => 'Vente annulée avec succès.']);
        } catch (\Exception $e) {
            DB::rollBack();
            return redirect()->back()->with(['error' => $e->getMessage()], 422);
        }
    }

    public function index()
    {
        $sales = Sale::where('status', 'retourné')
            ->with(['user', 'details.product'])
            ->orderBy('created_at', 'desc')
            ->paginate(15);
        
        return view('sales.return', compact('sales'));
    }

   /* public function pauseSale(Request $request)
    {
        try {
            DB::beginTransaction();
            
            $user = Auth::user();

            $reference = 'PAUSE-' . time() . rand(100, 999);
            $sale = Sale::create([
                'reference' => $reference,
                'user_id' => Auth::id(),
                'montant_total' => $request->montant_total,
                'status' => 'en pause',
                'magasin_id' => $user->magasin->id,
                'montant_paiement' => 0,
                'montant_due' => 0,
                'payment_status' => 'non payé',
            ]);

            $productIds = collect($request->products)->pluck('product_id')->toArray();
            $productsData = Product::whereIn('id', $productIds)->get()->keyBy('id');

            foreach ($request->products as $product) {
                $productData = $productsData[$product['product_id']] ?? null;

                if (!$productData || $productData->quantity < $product['quantity']) {
                    throw new \Exception("Stock insuffisant pour le produit ID: {$product['product_id']}");
                }
                SalesDetail::create([
                    'sale_id' => $sale->id,
                    'product_id' => $product['product_id'],
                    'quantity' => $product['quantity'],
                    'price' => $product['price'],
                    'gain' => ($product['price'] - $productData->wholesale_price ) * $product['quantity'],
                ]);
            }
            
            DB::commit();
            return response()->json(['success' => true, 'message' => 'Vente mise en pause avec succès']);
        } catch (\Exception $e) {
            DB::rollBack();
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }*/
   public function pauseSale(Request $request)
{
    $request->validate([
        'montant_total' => 'required|numeric|min:0',
        'products' => 'required|array|min:1',
        'products.*.product_id' => 'required|integer|exists:products,id',
        'products.*.quantity' => 'required|integer|min:1',
        'products.*.price' => 'required|numeric|min:0',
    ]);

    try {
        DB::beginTransaction();
        $user = Auth::user();

        // Check if the user's magasin relationship exists. 
        // If not, log the error and return a custom message.
        if (!$user->magasin) {
            \Log::error("Pause Sale Error: User " . $user->id . " does not have a magasin assigned.");
            throw new \Exception("Vente en pause impossible : l'utilisateur n'est pas associé à un magasin.");
        }
        
        $reference = 'PAUSE-' . time() . rand(100, 999);
        $sale = Sale::create([
            'reference' => $reference,
            'user_id' => $user->id,
            'magasin_id' => $user->magasin->id,
            'montant_total' => $request->montant_total,
            'status' => 'en pause',
            'montant_paiement' => 0,
            'montant_due' => 0,
            'payment_status' => 'non payé',
        ]);

        $productIds = collect($request->products)->pluck('product_id')->toArray();
        $productsData = Product::whereIn('id', $productIds)->get()->keyBy('id');

        foreach ($request->products as $product) {
            $productData = $productsData[$product['product_id']] ?? null;

            if (!$productData || $productData->quantity < $product['quantity']) {
                throw new \Exception("Stock insuffisant pour le produit ID: {$product['product_id']}");
            }

            SalesDetail::create([
                'sale_id' => $sale->id,
                'product_id' => $product['product_id'],
                'quantity' => $product['quantity'],
                'price' => $product['price'],
                'gain' => ($product['price'] - $productData->wholesale_price) * $product['quantity'],
            ]);
        }

        DB::commit();
        return response()->json(['success' => true, 'message' => 'Vente mise en pause avec succès']);
    } catch (\Exception $e) {
        DB::rollBack();
        \Log::error("Pause Sale Error: " . $e->getMessage());
        return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
    }
}


    public function resumeSale(Request $request)
    {
        try {
            $saleId = $request->sale_id;
            
            $sale = Sale::where('id', $saleId)
                        ->orWhere('reference', $saleId)
                        ->where('status', 'en pause')
                        ->with('details.product')
                        ->firstOrFail();
            
            $details = [];
            foreach ($sale->details as $item) {
                $currentStock = $item->product->quantity;
                
                $details[] = [
                    'product_id' => $item->product_id,
                    'product_name' => $item->product->name,
                    'quantity' => $item->quantity,
                    'price' => $item->price,
                    'stock' => $currentStock
                ];
            }
            
            return response()->json([
                'success' => true,
                'items' => $details,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function deletePausedSale(Request $request)
    {
        try {
            $saleId = $request->sale_id;
            
            $sale = Sale::where('id', $saleId)
                        ->orWhere('reference', $saleId)
                        ->where('status', 'en pause')
                        ->firstOrFail();
            
            SalesDetail::where('sale_id', $sale->id)->delete();
            $sale->delete();
            
            return response()->json(['success' => true]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => $e->getMessage()], 500);
        }
    }

    public function exportExcel(Request $request)
    {
        return Excel::download(new SalesExport($request), 'ventes.xlsx');
    }
    
    
    
    
    
    
    
    
    
    
    public function getFilteredSales(Request $request)
{
    if (!$request->ajax()) {
        return response()->json(['success' => false, 'message' => 'Requête non autorisée']);
    }
    
    $user = auth()->user();
    $userRole = $user->role->name;
    
    $query = Sale::query()->with('user');

    // Appliquer les filtres de rôle (même logique que searchSale)
    if ($userRole === 'Caissiere') {
        $query->where('user_id', $user->id)
              ->whereDate('created_at', Carbon::today());
    } elseif ($userRole === 'Administrateur') {
        $activeStoreId = session('active_store');
        
        if ($activeStoreId) {
            $query->where('magasin_id', $activeStoreId);
        }
    } else {
        $query->where('user_id', $user->id);
    }

    // Appliquer les filtres de date et statut
    if ($request->filled('start_date') && $request->filled('end_date')) {
        $query->whereBetween('created_at', [$request->start_date, $request->end_date]);
    }

    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $sales = $query->orderByDesc('created_at')->get();

    return response()->json(['success' => true, 'sales' => $sales]);
}
}