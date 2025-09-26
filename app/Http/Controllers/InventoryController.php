<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Unit;
use App\Models\Brand;
use App\Models\Magasin;
use App\Models\Product;
use App\Models\Category;
use App\Models\Fournisseur;
use Illuminate\Http\Request;
use App\Exports\ProductsExport;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel;
use App\Imports\ProductsImport;
use Picqer\Barcode\BarcodeGeneratorPNG;

class InventoryController extends Controller
{
    /**
     * Obtenir l'ID du magasin pour l'utilisateur courant
     */
    private function getCurrentMagasinId()
    {
        $user = Auth::user();
        
        if ($user->role->name === 'Administrateur') {
            $activeStoreId = session('active_store');
            if (!$activeStoreId) {
                // Si aucun magasin actif en session, rediriger ou utiliser le magasin de l'user
                return $user->magasin_id ?? null;
            }
            return $activeStoreId;
        }
        
        return $user->magasin_id;
    }

    /**
     * Vérifier l'accès à un produit selon le magasin
     */
    private function checkProductAccess($product)
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            abort(403, 'Aucun magasin sélectionné.');
        }
        
        if ($product->magasin_id !== $currentMagasinId) {
            abort(403, 'Accès non autorisé à ce produit.');
        }
    }

    // Display the list of products
    public function productList(Request $request)
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }

        $productQuery = Product::with(['category', 'brand', 'unit'])
            ->where('status', '1')
            ->where('magasin_id', $currentMagasinId)
            ->orderBy('created_at', 'DESC');
        
        // Filtres de recherche
        if ($request->filled('product')) {
            $productQuery->where('name', 'like', '%' . $request->product . '%');
        }
        if ($request->filled('category')) {
            $productQuery->where('category_id', $request->category);
        }
        if ($request->filled('brand')) {
            $productQuery->where('brand_id', $request->brand);
        }
        if ($request->filled('price')) {
            $productQuery->where('price', '<=', $request->price);
        }

        // Récupérer les catégories et marques du même magasin
        $categories = Category::where('status', '1')
            ->where('magasin_id', $currentMagasinId)
            ->get();
            
        $brands = Brand::where('magasin_id', $currentMagasinId)->get();
        
        $products = $productQuery->paginate(10);

        return view('inventory.products.index', compact('products', 'categories', 'brands'));
    }

    // Show the form to add a new product
    public function addProduct()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }

        $categories = Category::where('status', '1')
            ->where('magasin_id', $currentMagasinId)
            ->get();
            
        $brands = Brand::where('magasin_id', $currentMagasinId)->get();
        $units = Unit::where('magasin_id', $currentMagasinId)->get();
        $fournisseurs = Fournisseur::where('magasin_id', $currentMagasinId)->get();
        
        // Pour l'administrateur, permettre de voir tous les magasins pour assignation
        $user = Auth::user();
        if ($user->role->name === 'Administrateur') {
            $magasins = Magasin::where('status', '1')->get();
        } else {
            $magasins = Magasin::where('id', $currentMagasinId)->get();
        }

        return view('inventory.products.create', compact('categories', 'brands', 'units', 'magasins', 'fournisseurs'));
    }

    public function storeProduct(Request $request)
    {
        $user = Auth::user();
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $request->validate([
            'name'             => 'required|string|max:255',
            'barcode'          => 'nullable|string|max:50',
            'price'            => 'required|numeric|min:0',
            'wholesale_price'  => 'required|numeric|min:0',
            'quantity'         => 'required|integer|min:1',
            'seuil_alert'      => 'nullable|integer|min:0|lte:quantity',
            'type'             => 'required|in:En Gros,En Détails',
            'unit_id'          => 'nullable|exists:units,id',
            'category_id'      => 'nullable|exists:categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'fournisseur_id'   => 'nullable|exists:fournisseurs,id',
            'magasin_id'       => 'nullable|exists:magasins,id',
            'description'      => 'nullable|string|max:255',
            'date_fabrication' => 'nullable|date|before_or_equal:today',
            'date_expiration'  => 'nullable|date|after:date_fabrication',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
        
        $productCount = Product::count() + 1;
        $code = strtoupper(substr($request->name, 0, 2)) . sprintf('%04d', $productCount);
        
        // Déterminer le magasin_id : priorité au magasin courant, sauf si admin spécifie autre chose
        $magasinId = $currentMagasinId;
        if ($user->role->name === 'Administrateur' && $request->filled('magasin_id')) {
            $magasinId = $request->magasin_id;
        }
        
        // Validation supplémentaire : vérifier que les éléments liés appartiennent au bon magasin
        if ($request->filled('category_id')) {
            $category = Category::find($request->category_id);
            if (!$category || $category->magasin_id !== $magasinId) {
                return redirect()->back()->with('error', 'La catégorie sélectionnée n\'appartient pas au magasin choisi.');
            }
        }
        
        if ($request->filled('brand_id')) {
            $brand = Brand::find($request->brand_id);
            if (!$brand || $brand->magasin_id !== $magasinId) {
                return redirect()->back()->with('error', 'La marque sélectionnée n\'appartient pas au magasin choisi.');
            }
        }
        
        // Création du produit
        $product = Product::create([
            'name'             => $request->name,
            'code'             => $code,
            'barcode'          => $request->barcode,
            'price'            => $request->price,
            'wholesale_price'  => $request->wholesale_price,
            'quantity'         => $request->quantity,
            'seuil_alert'      => $request->seuil_alert,
            'type'             => $request->type,
            'unit_id'          => $request->unit_id,
            'category_id'      => $request->category_id,
            'brand_id'         => $request->brand_id,
            'fournisseur_id'   => $request->fournisseur_id,
            'magasin_id'       => $magasinId,
            'user_id'          => $user->id,
            'description'      => $request->description,
            'date_fabrication' => $request->date_fabrication,
            'date_expiration'  => $request->date_expiration,
        ]);
    
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($product->image && file_exists(public_path('images/products/' . $product->image))) {
                unlink(public_path('images/products/' . $product->image));
            }

            $product->image = $imageName;
        }
        
        // Génération du code-barres après enregistrement
        $barcodePath = $this->generateBarcode($product);
        $product->barcode_image = $barcodePath;
        $product->save();

        $notification = array(
            'message' => 'Produit ajouté avec succès !',
            'alert-type' => 'success'
        );
        return redirect()->route('inventory.products')->with($notification);
    }
    
    public function generateBarcode($product)
    {
        $generator = new BarcodeGeneratorPNG();
        $barcodeContent = $product->magasin->name . ' | ' . number_format($product->price, 2) . ' FCFA | ' . $product->barcode;
        $barcode = $generator->getBarcode($barcodeContent, $generator::TYPE_CODE_128, 4, 120);
        $barcodeDir = public_path('assets/barcodes/');
        $barcodePath = $barcodeDir . $product->id . '.png';
        if (!File::exists($barcodeDir)) {
            File::makeDirectory($barcodeDir, 0755, true, true);
        }
        file_put_contents($barcodePath, $barcode);
        return 'assets/barcodes/' . $product->id . '.png';
    }
    
    public function detailsProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->checkProductAccess($product);
        
        $currentMagasinId = $this->getCurrentMagasinId();
        
        $categories = Category::where('magasin_id', $currentMagasinId)->get();
        $brands = Brand::where('magasin_id', $currentMagasinId)->get();
        $units = Unit::where('magasin_id', $currentMagasinId)->get();
        $magasins = Magasin::where('status', '1')->get();

        return view('inventory.products.details', compact('product','categories', 'brands', 'units', 'magasins'));
    }
    
    public function editProduct($id)
    {
        $product = Product::findOrFail($id);
        $this->checkProductAccess($product);
        
        $currentMagasinId = $this->getCurrentMagasinId();
        
        $categories = Category::where('magasin_id', $currentMagasinId)->get();
        $brands = Brand::where('magasin_id', $currentMagasinId)->get();
        $units = Unit::where('magasin_id', $currentMagasinId)->get();
        $magasins = Magasin::where('status', '1')->get();
        $fournisseurs = Fournisseur::where('magasin_id', $currentMagasinId)->get();

        return view('inventory.products.edit', compact('product','categories', 'brands', 'units', 'magasins', 'fournisseurs'));
    }
    
    public function updateProductQuantity(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->checkProductAccess($product);
        
        $request->validate([
            'quantity' => 'required|integer|min:1',
        ]);

        $product->increment('quantity', $request->quantity);

        return redirect()->back()->with('success', 'Quantité mise à jour avec succès.');
    }

    public function updateProduct(Request $request, $id)
    {
        $product = Product::findOrFail($id);
        $this->checkProductAccess($product);
        
        $request->validate([
            'name'             => 'required|string|max:255',
            'barcode'          => 'required|string|max:50',
            'price'            => 'required|numeric|min:0',
            'wholesale_price'  => 'required|numeric|min:0',
            'quantity'         => 'required|integer|min:1',
            'seuil_alert'      => 'nullable|integer|min:0|lte:quantity',
            'type'             => 'required|in:En Gros,En Détails',
            'unit_id'          => 'nullable|exists:units,id',
            'category_id'      => 'nullable|exists:categories,id',
            'brand_id'         => 'nullable|exists:brands,id',
            'fournisseur_id'   => 'nullable|exists:fournisseurs,id',
            'magasin_id'       => 'nullable|exists:magasins,id',
            'description'      => 'nullable|string|max:255',
            'date_fabrication' => 'nullable|date|before_or_equal:today',
            'date_expiration'  => 'nullable|date|after:date_fabrication',
            'image'            => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);

        // Validation supplémentaire pour les éléments liés
        if ($request->filled('category_id')) {
            $category = Category::find($request->category_id);
            if (!$category || $category->magasin_id !== $product->magasin_id) {
                return redirect()->back()->with('error', 'La catégorie sélectionnée n\'appartient pas au même magasin.');
            }
        }

        // Mise à jour des informations du produit
        $product->update([
            'name'             => $request->name,
            'price'            => $request->price,
            'barcode'          => $request->barcode,
            'wholesale_price'  => $request->wholesale_price,
            'quantity'         => $request->quantity,
            'seuil_alert'      => $request->seuil_alert,
            'type'             => $request->type,
            'unit_id'          => $request->unit_id,
            'category_id'      => $request->category_id,
            'brand_id'         => $request->brand_id,
            'fournisseur_id'   => $request->fournisseur_id,
            'description'      => $request->description,
            'date_fabrication' => $request->date_fabrication,
            'date_expiration'  => $request->date_expiration,
        ]);
        
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $imageName = time() . '.' . $file->getClientOriginalExtension();
            $file->move(public_path('images/products'), $imageName);
            
            // Supprime l'ancien image si existant
            if ($product->image && file_exists(public_path('images/products/' . $product->image))) {
                unlink(public_path('images/products/' . $product->image));
            }

            $product->image = $imageName;
        }
        
        $barcodePath = $this->generateBarcode($product);
        $product->barcode_image = $barcodePath;
        $product->save();

        return redirect()->route('inventory.products')->with([
            'message' => 'Produit mis à jour avec succès !',
            'alert-type' => 'success'
        ]);
    }
    
    // Display expired products
    public function expiredProducts()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $products = Product::where('magasin_id', $currentMagasinId)
            ->whereRaw("STR_TO_DATE(date_expiration, '%d-%m-%Y') < ?", [Carbon::now()->format('Y-m-d')])
            ->get();

        return view('inventory.products.expired', compact('products'));
    }
    
    // Display products with low stock
    public function lowStocks()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $products = Product::where('magasin_id', $currentMagasinId)
            ->whereColumn('quantity', '<=', 'seuil_alert')
            ->paginate(10);

        return view('inventory.products.low_stocks', compact('products'));
    }

    // Manage product categories
    public function categories()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
    
        $categories = Category::where('status', '1')
            ->where('magasin_id', $currentMagasinId)
            ->get();
            
        $magasins = Magasin::where('status', '1')->get();

        return view('inventory.categories.index', compact('categories', 'magasins'));
    }

    // Manage product brands
    public function brands()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $brands = Brand::where('magasin_id', $currentMagasinId)->get();

        return view('inventory.brands.index', compact('brands'));
    }

    // Manage product units
    public function units()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $units = Unit::where('magasin_id', $currentMagasinId)->get();

        return view('inventory.units.index', compact('units'));
    }

    // Generate barcode for a product
    public function barcode($id)
    {
        $product = Product::findOrFail($id);
        
        try {
            $this->checkProductAccess($product);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        // Use a library to generate barcode (e.g., Picqer/Barcode)
        $barcode = \DNS1D::getBarcodePNG($product->barcode, 'C128');

        return response()->json(['barcode' => $barcode]);
    }

    // Generate QR code for a product
    public function qrcode($id)
    {
        $product = Product::findOrFail($id);
        
        try {
            $this->checkProductAccess($product);
        } catch (\Exception $e) {
            return response()->json(['error' => 'Accès non autorisé'], 403);
        }

        // Use a library to generate QR code (e.g., Simple QR Code)
        $qrcode = \QrCode::size(200)->generate($product->barcode);

        return response()->json(['qrcode' => $qrcode]);
    }
    
    public function exportPDF()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        $products = Product::where('magasin_id', $currentMagasinId)->get();
        $pdf = app('dompdf.wrapper');
        $pdf->loadView('products.pdf', compact('products'));
        return $pdf->download('products.pdf');
    }

    public function exportExcel()
    {
        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }
        
        return Excel::download(new ProductsExport($currentMagasinId), 'products.xlsx');
    }

    public function import(Request $request)
    {
        if (!$request->hasFile('csv_file')) {
            return redirect()->back()->with('error', 'Aucun fichier sélectionné.');
        }

        $file = $request->file('csv_file');

        if (!$file->isValid()) {
            return redirect()->back()->with('error', 'Le fichier est invalide.');
        }

        $currentMagasinId = $this->getCurrentMagasinId();
        
        if (!$currentMagasinId) {
            return redirect()->back()->with('error', 'Veuillez sélectionner un magasin.');
        }

        try {
            $storagePath = public_path("import/products/");
            if (!file_exists($storagePath)) {
                mkdir($storagePath, 0777, true);
            }
            $filename = 'import_' . time() . '.' . $file->getClientOriginalExtension();

            $file->move($storagePath, $filename);

            $fullPath = $storagePath . $filename;

            if (!file_exists($fullPath)) {
                throw new \Exception("Le fichier stocké est introuvable.");
            }

            Excel::import(new ProductsImport($currentMagasinId), $fullPath);

            return redirect()->back()->with('success', 'Produits importés avec succès.');

        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Erreur lors de l\'importation : ' . $e->getMessage());
        }
    }
    
    public function deleteProduct($id)
    {
        $produit = Product::findOrFail($id);
        $this->checkProductAccess($produit);
        
        try {
            $produit->update(['status' => $produit->status === '1' ? '0' : '1']);
            return redirect()->back()->with('success', 'Produit supprimé avec succès.');
        } catch (\Exception $e) {
            return redirect()->back()->with('error', 'Une erreur s\'est produite lors de la suppression.');
        }
    }
}