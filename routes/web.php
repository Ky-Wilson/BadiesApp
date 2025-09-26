<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UnitController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\BrandController;
use App\Http\Controllers\SalesController;
use App\Http\Controllers\StockController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\CategoryController;
use App\Http\Controllers\PurchaseController;
use App\Http\Controllers\SettingsController;
use App\Http\Controllers\Auth\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\CommunitiesController;
use App\Http\Controllers\RavitaillementController;

Route::get('/', [AuthController::class, 'index'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('connexion');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
Route::post('/set-active-store', function (Illuminate\Http\Request $request) {
    session(['active_store' => $request->store_id, 'active_store_name' => $request->store_name]);

    return response()->json(['status' => 'success']);
})->name('set_active_store');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/view/magasin/{id}', [DashboardController::class, 'magasin_report'])->name('dashboard_magasin');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/settings', [ProfileController::class, 'settings'])->name('settings');
    Route::post('/settings/update',[SettingsController::class, 'update'])->name('settings.update');
    Route::post('/profile/update-personal-info', [ProfileController::class, 'updatePersonalInfo'])->name('profile.updatePersonalInfo');
    Route::post('/profile/update-password', [ProfileController::class, 'updatePassword'])->name('profile.updatePassword');

    // Inventory Group
    Route::prefix('inventory')->name('inventory.')->group(function () {
        Route::get('/products', [InventoryController::class, 'productList'])->name('products');
        Route::post('/product/store', [InventoryController::class, 'storeProduct'])->name('products.store');
        Route::get('/product/details/{id}', [InventoryController::class, 'detailsProduct'])->name('products.details');
        Route::get('/product/edit/{id}', [InventoryController::class, 'editProduct'])->name('products.edit');
        Route::delete('/product/delete/{id}', [InventoryController::class, 'deleteProduct'])->name('products.delete');
        Route::put('/product/update/{id}', [InventoryController::class, 'updateProduct'])->name('products.update');
        Route::put('/product/update/quantity/{id}', [InventoryController::class, 'updateProductQuantity'])->name('products.update_quantity');

        Route::get('/add-product', [InventoryController::class, 'addProduct'])->name('add-product');
        Route::get('/expired-products', [InventoryController::class, 'expiredProducts'])->name('expired-products');
        Route::get('/low-stocks', [InventoryController::class, 'lowStocks'])->name('low-stocks');
        Route::get('/categories', [InventoryController::class, 'categories'])->name('categories');
        
        Route::get('/brands', [InventoryController::class, 'brands'])->name('brands');
        Route::post('/brands/store', [BrandController::class, 'store'])->name('brands.store');
        Route::put('/brands/update/{id}', [BrandController::class, 'update'])->name('brands.update');
        Route::delete('/brands/destroy/{id}', [BrandController::class, 'destroy'])->name('brands.destroy');

        Route::post('/units/store', [UnitController::class, 'store'])->name('units.store');
        Route::put('/units/update/{id}', [UnitController::class, 'update'])->name('units.update');
        Route::delete('/units/destroy/{id}', [UnitController::class, 'destroy'])->name('units.destroy');


        Route::get('/units', [InventoryController::class, 'units'])->name('units');
        Route::get('/barcode', [InventoryController::class, 'barcode'])->name('barcode');
        Route::get('/qrcode', [InventoryController::class, 'qrcode'])->name('qrcode');

        Route::get('/export/excel', [InventoryController::class, 'exportExcel'])->name('exportExcelProduct');
        Route::get('/export/pdf', [InventoryController::class, 'exportPDF'])->name('exportPDFProduct');
        Route::post('/products/import', [InventoryController::class, 'import'])->name('import');

        Route::post('categorie/store', [CategoryController::class, 'storeCategorie'])->name('categories.store');
        Route::put('categorie/update/{id}', [CategoryController::class, 'updateCategorie'])->name('categories.update');
        Route::delete('categorie/destroy/{id}', [CategoryController::class, 'destroyCategorie'])->name('categories.destroy');

    });

    // Stock Group
    Route::prefix('stock')->name('stock.')->group(function () {
        Route::get('/manage', [StockController::class, 'manage'])->name('manage');
        Route::get('/adjustment', [StockController::class, 'adjustment'])->name('adjustment');
        Route::get('/transfer', [StockController::class, 'transfer'])->name('transfer');
    });

    // Sales Group
    Route::prefix('sales')->name('sales.')->group(function () {
Route::get('/filtered-data', [SalesController::class, 'getFilteredSales'])->name('sales.filtered');        
        
        
        
        Route::get('/list', [SalesController::class, 'salesList'])->name('list');
        Route::get('/invoice-report', [SalesController::class, 'invoiceReport'])->name('invoice-report');
        Route::get('/returns', [SalesController::class, 'salesReturns'])->name('returns');
        Route::get('/pos', [SalesController::class, 'pos'])->name('pos');

        Route::get('/search-products', [SalesController::class, 'searchProducts'])->name('search.products');
        Route::get('/search-sales', [SalesController::class, 'searchSales'])->name('search.sales');
        Route::get('/get-product/{id}', [SalesController::class, 'getProduct'])->name('get.product');
        Route::get('/search-by-barcode', [SalesController::class, 'searchByBarcode'])->name('search.barcode');

        Route::post('/payment', [SalesController::class, 'storePayment'])->name('payment');

        Route::post('/retour', [SalesController::class, 'storeReturn'])->name('retour');

        Route::get('/details', [SalesController::class, 'getSaleDetails'])->name('details');

        Route::get('/returns', [SalesController::class, 'index'])->name('returns');
        Route::get('/filter/returns', [SalesController::class, 'filterReturns'])->name('filter.returns');
        Route::get('/search/sales', [SalesController::class, 'searchSales'])->name('search.sales');
        Route::get('/get/details', [SalesController::class, 'getSaleDetails'])->name('get.details');
        Route::get('/return/detail', [SalesController::class, 'getReturnDetail'])->name('return.detail');
        Route::post('/store/retour', [SalesController::class, 'storeReturn'])->name('store.retour');
        Route::post('/approve/return/{id}', [SalesController::class, 'approveReturn'])->name('approve.return');
        Route::post('/cancel/return/{id}', [SalesController::class, 'cancelReturn'])->name('cancel.return');
        
        Route::post('/pause', [SalesController::class, 'pauseSale'])->name('pause');
        Route::get('/resume', [SalesController::class, 'resumeSale'])->name('resume');
        Route::post('/delete-pause', [SalesController::class, 'deletePausedSale'])->name('delete.pause');

        Route::get('/search', [SalesController::class, 'searchSale'])->name('search');
        Route::get('export', [SalesController::class, 'exportExcel'])->name('export');

    });

    // Purchases Group
    Route::prefix('purchases')->name('purchases.')->group(function () {
        Route::get('/list', [PurchaseController::class, 'purchaseList'])->name('list');
        Route::get('/order-report', [PurchaseController::class, 'orderReport'])->name('order-report');
        Route::get('/returns', [PurchaseController::class, 'purchaseReturns'])->name('returns');

        Route::post('store', [PurchaseController::class, 'store'])->name('store');
        Route::get('edit/{id}', [PurchaseController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [PurchaseController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [PurchaseController::class, 'destroy'])->name('destroy');
    });
    // Purchases Group
    Route::prefix('ravitaillements')->name('ravitaillements.')->group(function () {
        Route::get('/list', [RavitaillementController::class, 'index'])->name('index');
        
        Route::post('store', [RavitaillementController::class, 'store'])->name('store');
        Route::get('edit/{id}', [RavitaillementController::class, 'edit'])->name('edit');
        Route::put('update/{id}', [RavitaillementController::class, 'update'])->name('update');
        Route::delete('destroy/{id}', [RavitaillementController::class, 'destroy'])->name('destroy');
    });

    // Finance Group
    Route::prefix('finance')->name('finance.')->group(function () {
        Route::get('/expenses', [FinanceController::class, 'expenseList'])->name('expenses');
        Route::get('/expense-categories', [FinanceController::class, 'expenseCategories'])->name('expense-categories');

        Route::post('/expenses/store', [FinanceController::class, 'storeDepense'])->name('expenses.store');
        Route::put('/expenses/update', [FinanceController::class, 'updateDepense'])->name('expenses.update');

        Route::post('/expenses/categorie/store', [FinanceController::class, 'storeDepenseCategorie'])->name('expenses.categorie.store');
        Route::put('/expenses/categorie/update/{id}', [FinanceController::class, 'updateDepenseCategorie'])->name('expenses.categorie.update');
        Route::delete('/expenses/categorie/destroy/{id}', [FinanceController::class, 'destroyDepenseCategorie'])->name('expenses.categorie.destroy');
    });

    // Communities Group
    Route::prefix('communities')->name('communities.')->group(function () {
        Route::get('/customers', [CommunitiesController::class, 'customers'])->name('customers');
        Route::get('/suppliers', [CommunitiesController::class, 'suppliers'])->name('suppliers');
        Route::get('/warehouse', [CommunitiesController::class, 'warehouse'])->name('warehouse');

        Route::post('/magasins/store', [CommunitiesController::class, 'storeMagasin'])->name('magasins.store');
        Route::put('/magasins/update/{id}', [CommunitiesController::class, 'updateMagasin'])->name('magasins.update');
        Route::delete('/magasins/destroy/{id}', [CommunitiesController::class, 'destroyMagasin'])->name('magasins.destroy');

        Route::post('/fournisseurs/store', [CommunitiesController::class, 'storeFournisseur'])->name('fournisseurs.store');
        Route::put('/fournisseurs/update/{id}', [CommunitiesController::class, 'updateFournisseur'])->name('fournisseurs.update');
        Route::delete('/fournisseurs/destroy/{id}', [CommunitiesController::class, 'destroyFournisseur'])->name('fournisseurs.destroy');

    });

    // Report Group
    Route::get('/reports/sales', [ReportController::class, 'salesReport'])->name('reports.sales');

    // User Management Group
    Route::prefix('users')->name('users.')->group(function () {
        Route::get('/', [UserController::class, 'index'])->name('index');
        Route::get('/roles-permissions', [UserController::class, 'rolesPermissions'])->name('roles-permissions');
        Route::get('/delete-account', [UserController::class, 'deleteAccount'])->name('delete-account');

        Route::post('/store', [UserController::class, 'store'])->name('store');
        Route::put('/update/{id}', [UserController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [UserController::class, 'destroy'])->name('destroy');

        Route::post('/debloque/{id}', [UserController::class, 'debloque'])->name('debloque');
    });
    Route::prefix('roles')->name('roles.')->group(function () {
        Route::get('/', [RoleController::class, 'index'])->name('index');

        Route::post('/store', [RoleController::class, 'store'])->name('store');
        Route::put('/update/{id}', [RoleController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [RoleController::class, 'destroy'])->name('destroy');
    });

});