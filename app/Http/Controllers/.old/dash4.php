<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Client;
use App\Models\Depense;
use App\Models\Magasin;
use App\Models\Product;
use App\Models\Category;
use App\Models\Purchases;
use App\Models\Fournisseur;
use App\Models\SalesDetail;
use Illuminate\Http\Request;
use App\Models\Ravitaillement;
use App\Models\PurchasesDetail;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $magasinId = $user->magasin_id ?? null;
        $userRole = $user->role->name;

        // Initialisation des variables
        $total_achats = $total_ventes = $total_depenses = $total_gains = $total_ravitaillements = 0;
        $depense_journaliere = 0;
        $vente_journaliere = 0;
        $clients = $products = $products_expires = $products_recents = $categories = $depenses = collect();
        $ventesParMois = $achatsParMois = $ventesParJour = collect();

        if ($userRole === 'Administrateur') {
            // Récupération du magasin actif depuis la session
            $activeStoreId = session('active_store');
            
            if ($activeStoreId && $activeStoreId != 'all') {
                // CALCULS POUR UN MAGASIN SPÉCIFIQUE
                $magasinSpecifique = intval($activeStoreId);
                
                // CALCUL CORRIGÉ: Valeur du stock initial (prix × quantité initiale)
                $valeur_stock_initial = Product::where('magasin_id', $magasinSpecifique)
                    ->where('status', '1')
                    ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                // Calcul de la valeur des produits vendus (au prix de vente)
                $valeur_produits_vendus = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinSpecifique)
                    ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                // Stock restant = Stock initial - Valeur des produits vendus
                $total_achats = $valeur_stock_initial - $valeur_produits_vendus;
                
                // AJUSTEMENTS SPÉCIFIQUES POUR LE MAGASIN ID 1
                if ($magasinSpecifique == 1) {
                    // Pour magasin 1: ventes depuis le 02/09/2025 + 1,099,800 FCFA - 197,000 FCFA
                    $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé')
                        ->whereDate('created_at', '>=', '2025-09-02')
                        ->sum('montant_total');
                    
                    $total_ventes = $ventes_depuis_02_septembre + 1099800 - 197000;
                    
                    // Pour magasin 1: toutes les dépenses + 11,500 FCFA
                    $total_depenses = Depense::where('magasin_id', 1)->sum('amount') + 11500;
                    
                    // Pour magasin 1: gains réels + 115,829 FCFA
                    $gains_reels = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', 1)
                        ->sum('sales_details.gain');
                    
                    $total_gains = $gains_reels + 115829;
                    
                } else {
                    // Pour les autres magasins: calculs normaux - 197,000 FCFA
                    $total_ventes = Sale::where('magasin_id', $magasinSpecifique)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé')
                        ->sum('montant_total') - 197000;
                    
                    $total_depenses = Depense::where('magasin_id', $magasinSpecifique)->sum('amount');
                    
                    $total_gains = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', $magasinSpecifique)
                        ->sum('sales_details.gain');
                }
                
                // Ravitaillements pour le magasin spécifique
                $total_ravitaillements = Ravitaillement::where('magasin_id', $magasinSpecifique)
                    ->where('status', 'Validé')
                    ->sum('montant_total');
                
                // Ventes et dépenses du jour pour le magasin spécifique
                $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasinSpecifique)
                    ->whereDate('created_at', today())
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');
                
                $depenses_du_jour = Depense::where('magasin_id', $magasinSpecifique)
                    ->whereDate('created_at', today())
                    ->sum('amount');
                
                $depense_journaliere = $depenses_du_jour;
                // Déduction des dépenses journalières des ventes journalières
                $vente_journaliere = $ventes_du_jour_actuelles - $depenses_du_jour;
                
                // Collections filtrées par le magasin spécifique
                $clients = Client::all();
                $fournisseurs = Fournisseur::where('magasin_id', $magasinSpecifique)->get();
                $products = Product::where('magasin_id', $magasinSpecifique)->get();
                $products_expires = Product::where('magasin_id', $magasinSpecifique)
                    ->whereDate('date_expiration', '<=', now())->get();
                $products_recents = Product::where('magasin_id', $magasinSpecifique)
                    ->latest()->take(3)->get();
                $categories = Category::where('magasin_id', $magasinSpecifique)->get();
                $depenses = Depense::where('magasin_id', $magasinSpecifique)->get();

                // Graphiques filtrés par le magasin spécifique
                $ventesParMois = Sale::where('magasin_id', $magasinSpecifique)
                    ->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

                // Pour les achats par mois, on calcule la valeur du stock restant par mois
                $achatsParMois = collect();
                for ($mois = 1; $mois <= 12; $mois++) {
                    $stock_initial_mois = Product::where('magasin_id', $magasinSpecifique)
                        ->where('status', '1')
                        ->whereMonth('created_at', '<=', $mois)
                        ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                        ->value('total') ?? 0;
                    
                    $vendus_jusqu_mois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->join('products', 'products.id', '=', 'sales_details.product_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', $magasinSpecifique)
                        ->whereMonth('sales.created_at', '<=', $mois)
                        ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                        ->value('total') ?? 0;
                    
                    $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                    if ($stock_restant_mois > 0) {
                        $achatsParMois[$mois] = $stock_restant_mois;
                    }
                }

                $ventesParJour = Sale::where('magasin_id', $magasinSpecifique)
                    ->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                    ->whereBetween('created_at', [now()->subDays(30), now()])
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->groupBy('jour')
                    ->orderBy('jour')
                    ->pluck('total', 'jour');
                    
            } else {
                // CALCULS GLOBAUX POUR TOUS LES MAGASINS
                $valeur_stock_initial_global = Product::where('status', '1')
                    ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $valeur_produits_vendus_global = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $total_achats = $valeur_stock_initial_global - $valeur_produits_vendus_global;
                
                // Calculs globaux avec ajustements du magasin 1 inclus et déduction de 197,000
                $ventes_autres_magasins = Sale::where('magasin_id', '!=', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');
                
                $ventes_magasin_1_depuis_02_septembre = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereDate('created_at', '>=', '2025-09-02')
                    ->sum('montant_total');
                
                $total_ventes = $ventes_autres_magasins + $ventes_magasin_1_depuis_02_septembre + 1099800 - 197000;
                
                $total_depenses = Depense::sum('amount') + 11500;
                
                $gains_autres_magasins = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', '!=', 1)
                    ->sum('sales_details.gain');
                
                $gains_magasin_1 = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', 1)
                    ->sum('sales_details.gain');
                
                $total_gains = $gains_autres_magasins + $gains_magasin_1 + 115829;
                
                $total_ravitaillements = Ravitaillement::where('status', 'Validé')->sum('montant_total');

                $ventes_du_jour_actuelles = Sale::whereDate('created_at', today())
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');

                $depense_journaliere = Depense::whereDate('created_at', today())->sum('amount');
                // Déduction des dépenses journalières des ventes journalières
                $vente_journaliere = $ventes_du_jour_actuelles - $depense_journaliere;

                // Collections globales
                $clients = Client::all();
                $fournisseurs = Fournisseur::all();
                $products = Product::all();
                $products_expires = Product::whereDate('date_expiration', '<=', now())->get();
                $products_recents = Product::latest()->take(3)->get();
                $categories = Category::all();
                $depenses = Depense::all();

                // Graphiques globaux
                $ventesParMois = Sale::selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

                // Calcul global du stock restant par mois
                $achatsParMois = collect();
                for ($mois = 1; $mois <= 12; $mois++) {
                    $stock_initial_global_mois = Product::where('status', '1')
                        ->whereMonth('created_at', '<=', $mois)
                        ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                        ->value('total') ?? 0;
                    
                    $vendus_global_jusqu_mois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->join('products', 'products.id', '=', 'sales_details.product_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->whereMonth('sales.created_at', '<=', $mois)
                        ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                        ->value('total') ?? 0;
                    
                    $stock_restant_global_mois = $stock_initial_global_mois - $vendus_global_jusqu_mois;
                    if ($stock_restant_global_mois > 0) {
                        $achatsParMois[$mois] = $stock_restant_global_mois;
                    }
                }

                $ventesParJour = Sale::selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                    ->whereBetween('created_at', [now()->subDays(30), now()])
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->groupBy('jour')
                    ->orderBy('jour')
                    ->pluck('total', 'jour');
            }

        } elseif ($userRole === 'Gestionnaire' && $magasinId) {
            // GESTIONNAIRE - Calculs pour son magasin uniquement
            $valeur_stock_initial = Product::where('magasin_id', $magasinId)
                ->where('status', '1')
                ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                ->value('total') ?? 0;
            
            $valeur_produits_vendus = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->join('products', 'products.id', '=', 'sales_details.product_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasinId)
                ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                ->value('total') ?? 0;
            
            $total_achats = $valeur_stock_initial - $valeur_produits_vendus;

            // Ajustements spécifiques si le gestionnaire gère le magasin 1
            if ($magasinId == 1) {
                $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereDate('created_at', '>=', '2025-09-02')
                    ->sum('montant_total');
                
                $total_ventes = $ventes_depuis_02_septembre + 1099800 - 197000;
                $total_depenses = Depense::where('magasin_id', 1)->sum('amount') + 11500;
                
                $gains_reels = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', 1)
                    ->sum('sales_details.gain');
                
                $total_gains = $gains_reels + 115829;
            } else {
                $total_ventes = Sale::where('magasin_id', $magasinId)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total') - 197000;

                $total_depenses = Depense::where('magasin_id', $magasinId)->sum('amount');
                
                $total_gains = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId)
                    ->sum('sales_details.gain');
            }
            
            $total_ravitaillements = Ravitaillement::where('magasin_id', $magasinId)
                ->where('status', 'Validé')
                ->sum('montant_total');

            $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasinId)
                ->whereDate('created_at', today())
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->sum('montant_total');

            $depense_journaliere = Depense::where('magasin_id', $magasinId)
                ->whereDate('created_at', today())
                ->sum('amount');

            // Déduction des dépenses journalières des ventes journalières
            $vente_journaliere = $ventes_du_jour_actuelles - $depense_journaliere;

            // Collections filtrées par le magasin du gestionnaire
            $clients = Client::all();
            $fournisseurs = Fournisseur::where('magasin_id', $magasinId)->get();
            $products = Product::where('magasin_id', $magasinId)->get();
            $products_expires = Product::where('magasin_id', $magasinId)
                ->whereDate('date_expiration', '<=', now())->get();
            $products_recents = Product::where('magasin_id', $magasinId)
                ->latest()->take(3)->get();
            $categories = Category::where('magasin_id', $magasinId)->get();
            $depenses = Depense::where('magasin_id', $magasinId)->get();

            // Graphiques filtrés
            $ventesParMois = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

            // Calcul du stock restant par mois pour gestionnaire
            $achatsParMois = collect();
            for ($mois = 1; $mois <= 12; $mois++) {
                $stock_initial_mois = Product::where('magasin_id', $magasinId)
                    ->where('status', '1')
                    ->whereMonth('created_at', '<=', $mois)
                    ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $vendus_jusqu_mois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId)
                    ->whereMonth('sales.created_at', '<=', $mois)
                    ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                if ($stock_restant_mois > 0) {
                    $achatsParMois[$mois] = $stock_restant_mois;
                }
            }

            $ventesParJour = Sale::where('magasin_id', $magasinId)
                ->whereBetween('created_at', [now()->subDays(30), now()])
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                ->groupBy('jour')
                ->orderBy('jour')
                ->pluck('total', 'jour');
                
        } elseif ($userRole === 'Caissiere' && $magasinId) {
            // CAISSIERE - Calculs pour son magasin uniquement
            $total_ventes_journalier = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->whereDate('created_at', today())
                ->sum('montant_total');

            $depense_journaliere = Depense::where('magasin_id', $magasinId)
                ->whereDate('created_at', today())
                ->sum('amount');

            // Déduction des dépenses journalières des ventes journalières
            $vente_journaliere = $total_ventes_journalier - $depense_journaliere;

            $total_ventes_hebdomadaire = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                ->sum('montant_total');

            $total_ventes_mensuel = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasinId)
                ->whereMonth('created_at', now()->month)
                ->sum('montant_total');

            $depenses = Depense::where('magasin_id', $magasinId)->sum('amount');

            $ventesParMois = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasinId)
                ->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

            // Pour la caissière, on garde le calcul simple du stock restant
            $achatsParMois = collect();
            for ($mois = 1; $mois <= 12; $mois++) {
                $stock_initial_mois = Product::where('magasin_id', $magasinId)
                    ->where('status', '1')
                    ->whereMonth('created_at', '<=', $mois)
                    ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $vendus_jusqu_mois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId)
                    ->whereMonth('sales.created_at', '<=', $mois)
                    ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                    ->value('total') ?? 0;
                
                $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                if ($stock_restant_mois > 0) {
                    $achatsParMois[$mois] = $stock_restant_mois;
                }
            }

            $ventesParJour = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasinId)
                ->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                ->whereBetween('created_at', [now()->subDays(30), now()])
                ->groupBy('jour')
                ->orderBy('jour')
                ->pluck('total', 'jour');
                
            return view('dashboard', compact(
                'total_ventes_journalier', 
                'total_ventes_hebdomadaire', 
                'total_ventes_mensuel', 
                'depenses', 
                'ventesParMois', 
                'ventesParJour', 
                'achatsParMois', 
                'vente_journaliere', 
                'depense_journaliere'
            ));
        }

        // Préparation des variables pour la vue selon le rôle
        if ($userRole === 'Administrateur') {
            return view('dashboard', compact(
                'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
                'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
                'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
                'total_ravitaillements', 'vente_journaliere', 'depense_journaliere'
            ));
        } else {
            return view('dashboard', compact(
                'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
                'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
                'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
                'total_ravitaillements', 'vente_journaliere', 'depense_journaliere'
            ));
        }
    }

    public function magasin_report($id)
    {
        $user = Auth::user();
        $magasinId = $user->magasin_id ?? null;
        $userRole = $user->role->name;
        $magasin = Magasin::findOrFail($id);

        // Initialisation des variables
        $total_achats = $total_ventes = $total_depenses = $total_gains = $total_ravitaillements = 0;
        $depense_journaliere = $vente_journaliere = 0;
        $clients = $products = $products_expires = $products_recents = $categories = $depenses = collect();

        // CALCUL CORRIGÉ: Stock restant = Stock initial - Produits vendus
        $valeur_stock_initial = Product::where('magasin_id', $magasin->id)
            ->where('status', '1')
            ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
            ->value('total') ?? 0;
        
        $valeur_produits_vendus = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
            ->join('products', 'products.id', '=', 'sales_details.product_id')
            ->where('sales.status', 'terminé')
            ->where('sales.payment_status', 'payé')
            ->where('sales.magasin_id', $magasin->id)
            ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
            ->value('total') ?? 0;
        
        $total_achats = $valeur_stock_initial - $valeur_produits_vendus;

        // Calculs avec ajustements spécifiques pour le magasin ID 1
        if ($magasin->id == 1) {
            // Magasin 1: ventes depuis le 02/09/2025 + 1,099,800 FCFA - 197,000 FCFA
            $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->whereDate('created_at', '>=', '2025-09-02')
                ->sum('montant_total');
            
            $total_ventes = $ventes_depuis_02_septembre + 1099800 - 197000;
            
            // Magasin 1: toutes les dépenses + 11,500 FCFA
            $total_depenses = Depense::where('magasin_id', 1)->sum('amount') + 11500;
            
            // Magasin 1: gains réels + 115,829 FCFA
            $gains_reels = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', 1)
                ->sum('sales_details.gain');
            
            $total_gains = $gains_reels + 115829;
            
        } else {
            // Autres magasins: calculs normaux - 197,000 FCFA
            $total_ventes = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasin->id)
                ->sum('montant_total') - 197000;
                
            $total_depenses = Depense::where('magasin_id', $magasin->id)->sum('amount');
            
            $total_gains = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasin->id)
                ->sum('sales_details.gain');
        }
        
        $total_ravitaillements = Ravitaillement::where('magasin_id', $magasin->id)
            ->where('status', 'Validé')
            ->sum('montant_total');

        // Calculs journaliers
        $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasin->id)
            ->where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->whereDate('created_at', today())
            ->sum('montant_total');

        $depense_journaliere = Depense::where('magasin_id', $magasin->id)
            ->whereDate('created_at', today())
            ->sum('amount');

        // Déduction des dépenses journalières des ventes journalières
        $vente_journaliere = $ventes_du_jour_actuelles - $depense_journaliere;
            
        // Collections filtrées par magasin
        $clients = Client::all();
        $fournisseurs = Fournisseur::where('magasin_id', $magasin->id)->get();
        $products = Product::where('magasin_id', $magasin->id)->get();
        $products_expires = Product::where('magasin_id', $magasin->id)
            ->whereDate('date_expiration', '<=', now())->get();
        $products_recents = Product::where('magasin_id', $magasin->id)
            ->latest()->take(3)->get();
        $categories = Category::where('magasin_id', $magasin->id)->get();
        $depenses = Depense::where('magasin_id', $magasin->id)->get();

        // Graphiques filtrés par magasin
        $ventesParMois = Sale::where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->where('magasin_id', $magasin->id)
            ->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois');

        // Calcul du stock restant par mois pour le rapport magasin
        $achatsParMois = collect();
        for ($mois = 1; $mois <= 12; $mois++) {
            $stock_initial_mois = Product::where('magasin_id', $magasin->id)
                ->where('status', '1')
                ->whereMonth('created_at', '<=', $mois)
                ->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')
                ->value('total') ?? 0;
            
            $vendus_jusqu_mois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->join('products', 'products.id', '=', 'sales_details.product_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasin->id)
                ->whereMonth('sales.created_at', '<=', $mois)
                ->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')
                ->value('total') ?? 0;
            
            $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
            if ($stock_restant_mois > 0) {
                $achatsParMois[$mois] = $stock_restant_mois;
            }
        }

        $ventesParJour = Sale::where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->where('magasin_id', $magasin->id)
            ->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
            ->whereBetween('created_at', [now()->subDays(30), now()])
            ->groupBy('jour')
            ->orderBy('jour')
            ->pluck('total', 'jour');

        return view('magasin_dashboard', compact(
            'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
            'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
            'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
            'total_ravitaillements', 'vente_journaliere', 'depense_journaliere'
        ));
    }
}
