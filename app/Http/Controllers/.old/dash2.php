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
        $clients = $products = $products_expires = $products_recents = $categories = $depenses = $fournisseurs = collect();
        $ventesParMois = $achatsParMois = $ventesParJour = collect();

        if ($userRole === 'Administrateur') {
            // Récupération du magasin actif depuis la session
            $activeStoreId = session('active_store');
            
            if ($activeStoreId && $activeStoreId != 'all') {
                // CALCULS POUR UN MAGASIN SPÉCIFIQUE
                $magasinSpecifique = intval($activeStoreId);
                
                // Calcul des achats bruts avec PurchasesDetail
                $total_commandes_brut = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                    ->where('purchases.magasin_id', $magasinSpecifique)
                    ->where('purchases.status', 'Validé')
                    ->selectRaw('SUM(purchases_details.price * purchases_details.quantity) as total')
                    ->value('total') ?? 0;

                // Calcul du total des ventes pour déduction
                $total_ventes_pour_deduction = Sale::where('magasin_id', $magasinSpecifique)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');

                // Déduction des ventes du total des commandes
                $total_commandes = max(0, $total_commandes_brut - $total_ventes_pour_deduction);
                
                $total_prix_achats = Product::where('magasin_id', $magasinSpecifique)
                    ->where('status', '1')
                    ->sum('wholesale_price');
                
                $total_achats = $total_commandes + $total_prix_achats;
                
                // AJUSTEMENTS SPÉCIFIQUES POUR LE MAGASIN ID 1
                if ($magasinSpecifique == 1) {
                    // Pour magasin 1: ventes depuis le 02/09/2025 + 1,099,800 FCFA
                    $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé')
                        ->whereDate('created_at', '>=', '2025-09-02')
                        ->sum('montant_total');
                    
                    $total_ventes = $ventes_depuis_02_septembre + 1099800;
                    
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
                    // Pour les autres magasins: calculs normaux
                    $total_ventes = Sale::where('magasin_id', $magasinSpecifique)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé')
                        ->sum('montant_total');
                    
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
                
                // Ajustement pour les dépenses journalières du magasin 1
                if ($magasinSpecifique == 1) {
                    $depense_journaliere = $depenses_du_jour; // Pas d'ajustement sur les dépenses journalières
                } else {
                    $depense_journaliere = $depenses_du_jour;
                }
                
                $vente_journaliere = $ventes_du_jour_actuelles;
                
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

                $achatsParMois = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                    ->where('purchases.magasin_id', $magasinSpecifique)
                    ->where('purchases.status', 'Validé')
                    ->selectRaw('MONTH(purchases.created_at) as mois, SUM(purchases_details.price * purchases_details.quantity) as total')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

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
                $total_commandes_brut = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                    ->where('purchases.status', 'Validé')
                    ->selectRaw('SUM(purchases_details.price * purchases_details.quantity) as total')
                    ->value('total') ?? 0;

                // Calcul du total des ventes globales pour déduction
                $ventes_autres_magasins = Sale::where('magasin_id', '!=', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');
                
                $ventes_magasin_1_depuis_02_septembre = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereDate('created_at', '>=', '2025-09-02')
                    ->sum('montant_total');
                
                $total_ventes_pour_deduction_global = $ventes_autres_magasins + $ventes_magasin_1_depuis_02_septembre + 1099800;
                
                // Déduction des ventes du total des commandes
                $total_commandes = max(0, $total_commandes_brut - $total_ventes_pour_deduction_global);
                
                $total_prix_achats = Product::where('status', '1')->sum('wholesale_price');
                $total_achats = $total_commandes + $total_prix_achats;
                
                // Calculs globaux avec ajustements du magasin 1 inclus
                $total_ventes = $total_ventes_pour_deduction_global;
                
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
                $vente_journaliere = $ventes_du_jour_actuelles;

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

                $achatsParMois = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                    ->where('purchases.status', 'Validé')
                    ->selectRaw('MONTH(purchases.created_at) as mois, SUM(purchases_details.price * purchases_details.quantity) as total')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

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
            $total_commandes_brut = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                ->where('purchases.magasin_id', $magasinId)
                ->where('purchases.status', 'Validé')
                ->selectRaw('SUM(purchases_details.price * purchases_details.quantity) as total')
                ->value('total') ?? 0;

            // Calcul du total des ventes pour déduction
            $total_ventes_pour_deduction = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->sum('montant_total');

            // Déduction des ventes du total des commandes
            $total_commandes = max(0, $total_commandes_brut - $total_ventes_pour_deduction);
            
            $total_prix_achats = Product::where('magasin_id', $magasinId)
                ->where('status', '1')
                ->sum('wholesale_price');
            
            $total_achats = $total_commandes + $total_prix_achats;

            // Ajustements spécifiques si le gestionnaire gère le magasin 1
            if ($magasinId == 1) {
                $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereDate('created_at', '>=', '2025-09-02')
                    ->sum('montant_total');
                
                $total_ventes = $ventes_depuis_02_septembre + 1099800;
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
                    ->sum('montant_total');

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

            $vente_journaliere = $ventes_du_jour_actuelles;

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

            $achatsParMois = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                ->where('purchases.magasin_id', $magasinId)
                ->where('purchases.status', 'Validé')
                ->selectRaw('MONTH(purchases.created_at) as mois, SUM(purchases_details.price * purchases_details.quantity) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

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

            $vente_journaliere = $total_ventes_journalier;

            $depense_journaliere = Depense::where('magasin_id', $magasinId)
                ->whereDate('created_at', today())
                ->sum('amount');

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

            $achatsParMois = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
                ->where('purchases.magasin_id', $magasinId)
                ->where('purchases.status', 'Validé')
                ->selectRaw('MONTH(purchases.created_at) as mois, SUM(purchases_details.price * purchases_details.quantity) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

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

        // Calculs avec ajustements spécifiques pour le magasin ID 1
        if ($magasin->id == 1) {
            // Magasin 1: ventes depuis le 02/09/2025 + 1,099,800 FCFA
            $ventes_depuis_02_septembre = Sale::where('magasin_id', 1)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->whereDate('created_at', '>=', '2025-09-02')
                ->sum('montant_total');
            
            $total_ventes = $ventes_depuis_02_septembre + 1099800;
            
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
            // Autres magasins: calculs normaux
            $total_ventes = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasin->id)
                ->sum('montant_total');
                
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

        // Calcul des achats bruts avec PurchasesDetail
        $total_commandes_brut = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
            ->where('purchases.magasin_id', $magasin->id)
            ->where('purchases.status', 'Validé')
            ->selectRaw('SUM(purchases_details.price * purchases_details.quantity) as total')
            ->value('total') ?? 0;

        // Déduction des ventes du total des commandes
        $total_commandes = max(0, $total_commandes_brut - $total_ventes);
            
        $total_prix_achats = Product::where('magasin_id', $magasin->id)
            ->where('status', '1')
            ->sum('wholesale_price');

        $total_achats = $total_commandes + $total_prix_achats;

        // Calculs journaliers
        $vente_journaliere = Sale::where('magasin_id', $magasin->id)
            ->where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->whereDate('created_at', today())
            ->sum('montant_total');

        $depense_journaliere = Depense::where('magasin_id', $magasin->id)
            ->whereDate('created_at', today())
            ->sum('amount');
            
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

        $achatsParMois = PurchasesDetail::join('purchases', 'purchases_details.purchases_id', '=', 'purchases.id')
            ->where('purchases.magasin_id', $magasin->id)
            ->where('purchases.status', 'Validé')
            ->selectRaw('MONTH(purchases.created_at) as mois, SUM(purchases_details.price * purchases_details.quantity) as total')
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois');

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