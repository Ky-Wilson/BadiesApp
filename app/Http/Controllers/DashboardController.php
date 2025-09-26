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
use Carbon\Carbon;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $user = Auth::user();
        $magasinId = $user->magasin_id ?? null;
        $userRole = $user->role->name;

        // Récupération des filtres de date
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');
        
        // Si pas de dates spécifiées, utiliser la période complète
        if (!$dateDebut || !$dateFin) {
            $dateDebut = null;
            $dateFin = null;
        } else {
            // Validation et conversion des dates
            $dateDebut = Carbon::parse($dateDebut)->startOfDay();
            $dateFin = Carbon::parse($dateFin)->endOfDay();
        }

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
                // CALCULS POUR UN MAGASIN SPÉCIFIQUE AVEC FILTRAGE PAR DATE
                $magasinSpecifique = intval($activeStoreId);
                
                // CALCUL CORRIGÉ: Valeur du stock initial (prix × quantité initiale)
                $stockQuery = Product::where('magasin_id', $magasinSpecifique)->where('status', '1');
                if ($dateDebut && $dateFin) {
                    $stockQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $valeur_stock_initial = $stockQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                // Calcul de la valeur des produits vendus (au prix de vente) avec filtrage
                $ventesQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinSpecifique);
                
                if ($dateDebut && $dateFin) {
                    $ventesQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $valeur_produits_vendus = $ventesQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                // Stock restant = Stock initial - Valeur des produits vendus
                $total_achats = $valeur_stock_initial - $valeur_produits_vendus;
                
                // AJUSTEMENTS SPÉCIFIQUES POUR LE MAGASIN ID 1 avec filtrage
                if ($magasinSpecifique == 1) {
                    $ventesQuery1 = Sale::where('magasin_id', 1)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé');
                    
                    if ($dateDebut && $dateFin) {
                        $ventesQuery1->whereBetween('created_at', [$dateDebut, $dateFin]);
                    } else {
                        $ventesQuery1->whereDate('created_at', '>=', '2025-09-02');
                    }
                    
                    $ventes_periode = $ventesQuery1->sum('montant_total');
                    
                    // Ajustements conditionnels selon la période
                    $ajustement_ventes = ($dateDebut && $dateFin) ? 0 : (1099800 - 197000);
                    $total_ventes = $ventes_periode + $ajustement_ventes;
                    
                    // Dépenses avec filtrage
                    $depensesQuery1 = Depense::where('magasin_id', 1);
                    if ($dateDebut && $dateFin) {
                        $depensesQuery1->whereBetween('created_at', [$dateDebut, $dateFin]);
                    }
                    $ajustement_depenses = ($dateDebut && $dateFin) ? 0 : 11500;
                    $total_depenses = $depensesQuery1->sum('amount') + $ajustement_depenses;
                    
                    // Gains avec filtrage
                    $gainsQuery1 = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', 1);
                    
                    if ($dateDebut && $dateFin) {
                        $gainsQuery1->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $gains_reels = $gainsQuery1->sum('sales_details.gain');
                    $ajustement_gains = ($dateDebut && $dateFin) ? 0 : 115829;
                    $total_gains = $gains_reels + $ajustement_gains;
                    
                } else {
                    // Pour les autres magasins: calculs normaux avec filtrage
                    $ventesQueryAutres = Sale::where('magasin_id', $magasinSpecifique)
                        ->where('payment_status', 'payé')
                        ->where('status', 'terminé');
                    
                    if ($dateDebut && $dateFin) {
                        $ventesQueryAutres->whereBetween('created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $ajustement_autres = ($dateDebut && $dateFin) ? 0 : -197000;
                    $total_ventes = $ventesQueryAutres->sum('montant_total') + $ajustement_autres;
                    
                    $depensesQueryAutres = Depense::where('magasin_id', $magasinSpecifique);
                    if ($dateDebut && $dateFin) {
                        $depensesQueryAutres->whereBetween('created_at', [$dateDebut, $dateFin]);
                    }
                    $total_depenses = $depensesQueryAutres->sum('amount');
                    
                    $gainsQueryAutres = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', $magasinSpecifique);
                    
                    if ($dateDebut && $dateFin) {
                        $gainsQueryAutres->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $total_gains = $gainsQueryAutres->sum('sales_details.gain');
                }
                
                // Ravitaillements avec filtrage
                $ravitaillementsQuery = Ravitaillement::where('magasin_id', $magasinSpecifique)->where('status', 'Validé');
                if ($dateDebut && $dateFin) {
                    $ravitaillementsQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $total_ravitaillements = $ravitaillementsQuery->sum('montant_total');
                
                // Ventes et dépenses du jour pour le magasin spécifique
                $dateFiltre = $dateFin ? $dateFin->toDateString() : today();
                
                $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasinSpecifique)
                    ->whereDate('created_at', $dateFiltre)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');
                
                $depenses_du_jour = Depense::where('magasin_id', $magasinSpecifique)
                    ->whereDate('created_at', $dateFiltre)
                    ->sum('amount');
                
                $depense_journaliere = $depenses_du_jour;
                $vente_journaliere = $ventes_du_jour_actuelles - $depenses_du_jour;
                
                // Collections (pas de filtrage par date pour les listes de base)
                $clients = Client::all();
                $fournisseurs = Fournisseur::where('magasin_id', $magasinSpecifique)->get();
                $products = Product::where('magasin_id', $magasinSpecifique)->get();
                $products_expires = Product::where('magasin_id', $magasinSpecifique)
                    ->whereDate('date_expiration', '<=', now())->get();
                $products_recents = Product::where('magasin_id', $magasinSpecifique)
                    ->latest()->take(3)->get();
                $categories = Category::where('magasin_id', $magasinSpecifique)->get();
                $depenses = Depense::where('magasin_id', $magasinSpecifique)->get();

                // Graphiques avec filtrage par date
                $ventesParMoisQuery = Sale::where('magasin_id', $magasinSpecifique)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesParMoisQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $ventesParMois = $ventesParMoisQuery->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

                // Calcul des achats par mois avec filtrage
                $achatsParMois = collect();
                $moisDebut = $dateDebut ? $dateDebut->month : 1;
                $moisFin = $dateFin ? $dateFin->month : 12;
                
                for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
                    $stockQueryMois = Product::where('magasin_id', $magasinSpecifique)
                        ->where('status', '1')
                        ->whereMonth('created_at', '<=', $mois);
                    
                    if ($dateDebut && $dateFin) {
                        $stockQueryMois->whereBetween('created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $stock_initial_mois = $stockQueryMois->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                    
                    $vendusQueryMois = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->join('products', 'products.id', '=', 'sales_details.product_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->where('sales.magasin_id', $magasinSpecifique)
                        ->whereMonth('sales.created_at', '<=', $mois);
                    
                    if ($dateDebut && $dateFin) {
                        $vendusQueryMois->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $vendus_jusqu_mois = $vendusQueryMois->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                    
                    $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                    if ($stock_restant_mois > 0) {
                        $achatsParMois[$mois] = $stock_restant_mois;
                    }
                }

                $ventesParJourQuery = Sale::where('magasin_id', $magasinSpecifique)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesParJourQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                } else {
                    $ventesParJourQuery->whereBetween('created_at', [now()->subDays(30), now()]);
                }
                
                $ventesParJour = $ventesParJourQuery->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                    ->groupBy('jour')
                    ->orderBy('jour')
                    ->pluck('total', 'jour');
                    
            } else {
                // CALCULS GLOBAUX POUR TOUS LES MAGASINS avec filtrage
                $stockGlobalQuery = Product::where('status', '1');
                if ($dateDebut && $dateFin) {
                    $stockGlobalQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $valeur_stock_initial_global = $stockGlobalQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $vendusGlobalQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé');
                
                if ($dateDebut && $dateFin) {
                    $vendusGlobalQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $valeur_produits_vendus_global = $vendusGlobalQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $total_achats = $valeur_stock_initial_global - $valeur_produits_vendus_global;
                
                // Calculs globaux avec ajustements et filtrage
                $ventesAutresQuery = Sale::where('magasin_id', '!=', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesAutresQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $ventes_autres_magasins = $ventesAutresQuery->sum('montant_total');
                
                $ventesMag1Query = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesMag1Query->whereBetween('created_at', [$dateDebut, $dateFin]);
                } else {
                    $ventesMag1Query->whereDate('created_at', '>=', '2025-09-02');
                }
                
                $ventes_magasin_1_periode = $ventesMag1Query->sum('montant_total');
                
                $ajustement_global = ($dateDebut && $dateFin) ? 0 : (1099800 - 197000);
                $total_ventes = $ventes_autres_magasins + $ventes_magasin_1_periode + $ajustement_global;
                
                // Dépenses globales avec filtrage
                $depensesGlobalQuery = Depense::query();
                if ($dateDebut && $dateFin) {
                    $depensesGlobalQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $ajustement_depenses_global = ($dateDebut && $dateFin) ? 0 : 11500;
                $total_depenses = $depensesGlobalQuery->sum('amount') + $ajustement_depenses_global;
                
                // Gains globaux avec filtrage
                $gainsAutresQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', '!=', 1);
                
                if ($dateDebut && $dateFin) {
                    $gainsAutresQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $gains_autres_magasins = $gainsAutresQuery->sum('sales_details.gain');
                
                $gainsMag1Query = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', 1);
                
                if ($dateDebut && $dateFin) {
                    $gainsMag1Query->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $gains_magasin_1 = $gainsMag1Query->sum('sales_details.gain');
                
                $ajustement_gains_global = ($dateDebut && $dateFin) ? 0 : 115829;
                $total_gains = $gains_autres_magasins + $gains_magasin_1 + $ajustement_gains_global;
                
                // Ravitaillements globaux avec filtrage
                $ravitaillementsGlobalQuery = Ravitaillement::where('status', 'Validé');
                if ($dateDebut && $dateFin) {
                    $ravitaillementsGlobalQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $total_ravitaillements = $ravitaillementsGlobalQuery->sum('montant_total');

                // Ventes et dépenses journalières globales
                $dateFiltre = $dateFin ? $dateFin->toDateString() : today();
                
                $ventes_du_jour_actuelles = Sale::whereDate('created_at', $dateFiltre)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->sum('montant_total');

                $depense_journaliere = Depense::whereDate('created_at', $dateFiltre)->sum('amount');
                $vente_journaliere = $ventes_du_jour_actuelles - $depense_journaliere;

                // Collections globales
                $clients = Client::all();
                $fournisseurs = Fournisseur::all();
                $products = Product::all();
                $products_expires = Product::whereDate('date_expiration', '<=', now())->get();
                $products_recents = Product::latest()->take(3)->get();
                $categories = Category::all();
                $depenses = Depense::all();

                // Graphiques globaux avec filtrage
                $ventesParMoisGlobalQuery = Sale::where('payment_status', 'payé')->where('status', 'terminé');
                if ($dateDebut && $dateFin) {
                    $ventesParMoisGlobalQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $ventesParMois = $ventesParMoisGlobalQuery->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                    ->groupBy('mois')
                    ->orderBy('mois')
                    ->pluck('total', 'mois');

                // Calcul global du stock restant par mois avec filtrage
                $achatsParMois = collect();
                $moisDebut = $dateDebut ? $dateDebut->month : 1;
                $moisFin = $dateFin ? $dateFin->month : 12;
                
                for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
                    $stockGlobalMoisQuery = Product::where('status', '1')->whereMonth('created_at', '<=', $mois);
                    if ($dateDebut && $dateFin) {
                        $stockGlobalMoisQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $stock_initial_global_mois = $stockGlobalMoisQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                    
                    $vendusGlobalMoisQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                        ->join('products', 'products.id', '=', 'sales_details.product_id')
                        ->where('sales.status', 'terminé')
                        ->where('sales.payment_status', 'payé')
                        ->whereMonth('sales.created_at', '<=', $mois);
                    
                    if ($dateDebut && $dateFin) {
                        $vendusGlobalMoisQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                    }
                    
                    $vendus_global_jusqu_mois = $vendusGlobalMoisQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                    
                    $stock_restant_global_mois = $stock_initial_global_mois - $vendus_global_jusqu_mois;
                    if ($stock_restant_global_mois > 0) {
                        $achatsParMois[$mois] = $stock_restant_global_mois;
                    }
                }

                $ventesParJourGlobalQuery = Sale::where('payment_status', 'payé')->where('status', 'terminé');
                if ($dateDebut && $dateFin) {
                    $ventesParJourGlobalQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                } else {
                    $ventesParJourGlobalQuery->whereBetween('created_at', [now()->subDays(30), now()]);
                }
                
                $ventesParJour = $ventesParJourGlobalQuery->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                    ->groupBy('jour')
                    ->orderBy('jour')
                    ->pluck('total', 'jour');
            }

        } elseif ($userRole === 'Gestionnaire' && $magasinId) {
            // GESTIONNAIRE - Calculs pour son magasin uniquement avec filtrage
            $stockGestionnaireQuery = Product::where('magasin_id', $magasinId)->where('status', '1');
            if ($dateDebut && $dateFin) {
                $stockGestionnaireQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            
            $valeur_stock_initial = $stockGestionnaireQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
            
            $vendusGestionnaireQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->join('products', 'products.id', '=', 'sales_details.product_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasinId);
            
            if ($dateDebut && $dateFin) {
                $vendusGestionnaireQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
            }
            
            $valeur_produits_vendus = $vendusGestionnaireQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
            
            $total_achats = $valeur_stock_initial - $valeur_produits_vendus;

            // Ajustements spécifiques si le gestionnaire gère le magasin 1
            if ($magasinId == 1) {
                $ventesGest1Query = Sale::where('magasin_id', 1)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesGest1Query->whereBetween('created_at', [$dateDebut, $dateFin]);
                } else {
                    $ventesGest1Query->whereDate('created_at', '>=', '2025-09-02');
                }
                
                $ventes_periode = $ventesGest1Query->sum('montant_total');
                $ajustement = ($dateDebut && $dateFin) ? 0 : (1099800 - 197000);
                $total_ventes = $ventes_periode + $ajustement;
                
                $depensesGest1Query = Depense::where('magasin_id', 1);
                if ($dateDebut && $dateFin) {
                    $depensesGest1Query->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $ajustement_dep = ($dateDebut && $dateFin) ? 0 : 11500;
                $total_depenses = $depensesGest1Query->sum('amount') + $ajustement_dep;
                
                $gainsGest1Query = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', 1);
                
                if ($dateDebut && $dateFin) {
                    $gainsGest1Query->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $gains_reels = $gainsGest1Query->sum('sales_details.gain');
                $ajustement_gains = ($dateDebut && $dateFin) ? 0 : 115829;
                $total_gains = $gains_reels + $ajustement_gains;
            } else {
                $ventesGestQuery = Sale::where('magasin_id', $magasinId)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé');
                
                if ($dateDebut && $dateFin) {
                    $ventesGestQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $ajustement = ($dateDebut && $dateFin) ? 0 : -197000;
                $total_ventes = $ventesGestQuery->sum('montant_total') + $ajustement;

                $depensesGestQuery = Depense::where('magasin_id', $magasinId);
                if ($dateDebut && $dateFin) {
                    $depensesGestQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                $total_depenses = $depensesGestQuery->sum('amount');
                
                $gainsGestQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId);
                
                if ($dateDebut && $dateFin) {
                    $gainsGestQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $total_gains = $gainsGestQuery->sum('sales_details.gain');
            }
            
            // Ravitaillements avec filtrage
            $ravitaillementsGestQuery = Ravitaillement::where('magasin_id', $magasinId)->where('status', 'Validé');
            if ($dateDebut && $dateFin) {
                $ravitaillementsGestQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            $total_ravitaillements = $ravitaillementsGestQuery->sum('montant_total');

            // Calculs journaliers avec filtrage
            $dateFiltre = $dateFin ? $dateFin->toDateString() : today();
            
            $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasinId)
                ->whereDate('created_at', $dateFiltre)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->sum('montant_total');

            $depense_journaliere = Depense::where('magasin_id', $magasinId)
                ->whereDate('created_at', $dateFiltre)
                ->sum('amount');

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

            // Graphiques filtrés avec dates
            $ventesParMoisGestQuery = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé');
            
            if ($dateDebut && $dateFin) {
                $ventesParMoisGestQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            
            $ventesParMois = $ventesParMoisGestQuery->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

            // Calcul du stock restant par mois pour gestionnaire avec filtrage
            $achatsParMois = collect();
            $moisDebut = $dateDebut ? $dateDebut->month : 1;
            $moisFin = $dateFin ? $dateFin->month : 12;
            
            for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
                $stockGestMoisQuery = Product::where('magasin_id', $magasinId)
                    ->where('status', '1')
                    ->whereMonth('created_at', '<=', $mois);
                
                if ($dateDebut && $dateFin) {
                    $stockGestMoisQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $stock_initial_mois = $stockGestMoisQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $vendusGestMoisQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId)
                    ->whereMonth('sales.created_at', '<=', $mois);
                
                if ($dateDebut && $dateFin) {
                    $vendusGestMoisQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $vendus_jusqu_mois = $vendusGestMoisQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                if ($stock_restant_mois > 0) {
                    $achatsParMois[$mois] = $stock_restant_mois;
                }
            }

            $ventesParJourGestQuery = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé');
            
            if ($dateDebut && $dateFin) {
                $ventesParJourGestQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            } else {
                $ventesParJourGestQuery->whereBetween('created_at', [now()->subDays(30), now()]);
            }
            
            $ventesParJour = $ventesParJourGestQuery->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
                ->groupBy('jour')
                ->orderBy('jour')
                ->pluck('total', 'jour');
                
        } elseif ($userRole === 'Caissiere' && $magasinId) {
            // CAISSIERE - Calculs pour son magasin uniquement avec filtrage
            $dateFiltre = $dateFin ? $dateFin->toDateString() : today();
            
            $total_ventes_journalier = Sale::where('magasin_id', $magasinId)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->whereDate('created_at', $dateFiltre)
                ->sum('montant_total');

            $depense_journaliere = Depense::where('magasin_id', $magasinId)
                ->whereDate('created_at', $dateFiltre)
                ->sum('amount');

            $vente_journaliere = $total_ventes_journalier - $depense_journaliere;

            // Ventes hebdomadaires avec filtrage
            if ($dateDebut && $dateFin) {
                $total_ventes_hebdomadaire = Sale::where('magasin_id', $magasinId)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereBetween('created_at', [$dateDebut, $dateFin])
                    ->sum('montant_total');
            } else {
                $total_ventes_hebdomadaire = Sale::where('magasin_id', $magasinId)
                    ->where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->whereBetween('created_at', [now()->startOfWeek(), now()->endOfWeek()])
                    ->sum('montant_total');
            }

            // Ventes mensuelles avec filtrage
            if ($dateDebut && $dateFin) {
                $total_ventes_mensuel = Sale::where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->where('magasin_id', $magasinId)
                    ->whereBetween('created_at', [$dateDebut, $dateFin])
                    ->sum('montant_total');
            } else {
                $total_ventes_mensuel = Sale::where('payment_status', 'payé')
                    ->where('status', 'terminé')
                    ->where('magasin_id', $magasinId)
                    ->whereMonth('created_at', now()->month)
                    ->sum('montant_total');
            }

            // Dépenses avec filtrage
            $depensesQuery = Depense::where('magasin_id', $magasinId);
            if ($dateDebut && $dateFin) {
                $depensesQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            $depenses = $depensesQuery->sum('amount');

            // Graphiques pour caissière avec filtrage
            $ventesParMoisCaissQuery = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasinId);
            
            if ($dateDebut && $dateFin) {
                $ventesParMoisCaissQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            
            $ventesParMois = $ventesParMoisCaissQuery->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
                ->groupBy('mois')
                ->orderBy('mois')
                ->pluck('total', 'mois');

            // Pour la caissière, calcul simple du stock restant avec filtrage
            $achatsParMois = collect();
            $moisDebut = $dateDebut ? $dateDebut->month : 1;
            $moisFin = $dateFin ? $dateFin->month : 12;
            
            for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
                $stockCaissMoisQuery = Product::where('magasin_id', $magasinId)
                    ->where('status', '1')
                    ->whereMonth('created_at', '<=', $mois);
                
                if ($dateDebut && $dateFin) {
                    $stockCaissMoisQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
                }
                
                $stock_initial_mois = $stockCaissMoisQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $vendusCaissMoisQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                    ->join('products', 'products.id', '=', 'sales_details.product_id')
                    ->where('sales.status', 'terminé')
                    ->where('sales.payment_status', 'payé')
                    ->where('sales.magasin_id', $magasinId)
                    ->whereMonth('sales.created_at', '<=', $mois);
                
                if ($dateDebut && $dateFin) {
                    $vendusCaissMoisQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
                }
                
                $vendus_jusqu_mois = $vendusCaissMoisQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
                
                $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
                if ($stock_restant_mois > 0) {
                    $achatsParMois[$mois] = $stock_restant_mois;
                }
            }

            $ventesParJourCaissQuery = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasinId);
            
            if ($dateDebut && $dateFin) {
                $ventesParJourCaissQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            } else {
                $ventesParJourCaissQuery->whereBetween('created_at', [now()->subDays(30), now()]);
            }
            
            $ventesParJour = $ventesParJourCaissQuery->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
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
                'depense_journaliere',
                'dateDebut',
                'dateFin'
            ));
        }

        // Préparation des variables pour la vue selon le rôle
        if ($userRole === 'Administrateur') {
            return view('dashboard', compact(
                'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
                'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
                'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
                'total_ravitaillements', 'vente_journaliere', 'depense_journaliere',
                'dateDebut', 'dateFin'
            ));
        } else {
            return view('dashboard', compact(
                'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
                'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
                'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
                'total_ravitaillements', 'vente_journaliere', 'depense_journaliere',
                'dateDebut', 'dateFin'
            ));
        }
    }

    public function magasin_report($id, Request $request)
    {
        $user = Auth::user();
        $magasinId = $user->magasin_id ?? null;
        $userRole = $user->role->name;
        $magasin = Magasin::findOrFail($id);

        // Récupération des filtres de date
        $dateDebut = $request->input('date_debut');
        $dateFin = $request->input('date_fin');
        
        if (!$dateDebut || !$dateFin) {
            $dateDebut = null;
            $dateFin = null;
        } else {
            $dateDebut = Carbon::parse($dateDebut)->startOfDay();
            $dateFin = Carbon::parse($dateFin)->endOfDay();
        }

        // Initialisation des variables
        $total_achats = $total_ventes = $total_depenses = $total_gains = $total_ravitaillements = 0;
        $depense_journaliere = $vente_journaliere = 0;
        $clients = $products = $products_expires = $products_recents = $categories = $depenses = collect();

        // CALCUL CORRIGÉ: Stock restant = Stock initial - Produits vendus avec filtrage
        $stockMagQuery = Product::where('magasin_id', $magasin->id)->where('status', '1');
        if ($dateDebut && $dateFin) {
            $stockMagQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
        }
        
        $valeur_stock_initial = $stockMagQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
        
        $vendusMagQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
            ->join('products', 'products.id', '=', 'sales_details.product_id')
            ->where('sales.status', 'terminé')
            ->where('sales.payment_status', 'payé')
            ->where('sales.magasin_id', $magasin->id);
        
        if ($dateDebut && $dateFin) {
            $vendusMagQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
        }
        
        $valeur_produits_vendus = $vendusMagQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
        
        $total_achats = $valeur_stock_initial - $valeur_produits_vendus;

        // Calculs avec ajustements spécifiques pour le magasin ID 1 et filtrage
        if ($magasin->id == 1) {
            $ventesMag1RepQuery = Sale::where('magasin_id', 1)
                ->where('payment_status', 'payé')
                ->where('status', 'terminé');
            
            if ($dateDebut && $dateFin) {
                $ventesMag1RepQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            } else {
                $ventesMag1RepQuery->whereDate('created_at', '>=', '2025-09-02');
            }
            
            $ventes_periode = $ventesMag1RepQuery->sum('montant_total');
            $ajustement = ($dateDebut && $dateFin) ? 0 : (1099800 - 197000);
            $total_ventes = $ventes_periode + $ajustement;
            
            $depensesMag1RepQuery = Depense::where('magasin_id', 1);
            if ($dateDebut && $dateFin) {
                $depensesMag1RepQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            $ajustement_dep = ($dateDebut && $dateFin) ? 0 : 11500;
            $total_depenses = $depensesMag1RepQuery->sum('amount') + $ajustement_dep;
            
            $gainsMag1RepQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', 1);
            
            if ($dateDebut && $dateFin) {
                $gainsMag1RepQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
            }
            
            $gains_reels = $gainsMag1RepQuery->sum('sales_details.gain');
            $ajustement_gains = ($dateDebut && $dateFin) ? 0 : 115829;
            $total_gains = $gains_reels + $ajustement_gains;
            
        } else {
            // Autres magasins: calculs normaux avec filtrage
            $ventesAutresMagQuery = Sale::where('payment_status', 'payé')
                ->where('status', 'terminé')
                ->where('magasin_id', $magasin->id);
            
            if ($dateDebut && $dateFin) {
                $ventesAutresMagQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            
            $ajustement = ($dateDebut && $dateFin) ? 0 : -197000;
            $total_ventes = $ventesAutresMagQuery->sum('montant_total') + $ajustement;
                
            $depensesAutresMagQuery = Depense::where('magasin_id', $magasin->id);
            if ($dateDebut && $dateFin) {
                $depensesAutresMagQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            $total_depenses = $depensesAutresMagQuery->sum('amount');
            
            $gainsAutresMagQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasin->id);
            
            if ($dateDebut && $dateFin) {
                $gainsAutresMagQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
            }
            
            $total_gains = $gainsAutresMagQuery->sum('sales_details.gain');
        }
        
        // Ravitaillements avec filtrage
        $ravitaillementsRepQuery = Ravitaillement::where('magasin_id', $magasin->id)->where('status', 'Validé');
        if ($dateDebut && $dateFin) {
            $ravitaillementsRepQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
        }
        $total_ravitaillements = $ravitaillementsRepQuery->sum('montant_total');

        // Calculs journaliers avec filtrage
        $dateFiltre = $dateFin ? $dateFin->toDateString() : today();
        
        $ventes_du_jour_actuelles = Sale::where('magasin_id', $magasin->id)
            ->where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->whereDate('created_at', $dateFiltre)
            ->sum('montant_total');

        $depense_journaliere = Depense::where('magasin_id', $magasin->id)
            ->whereDate('created_at', $dateFiltre)
            ->sum('amount');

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

        // Graphiques filtrés par magasin et dates
        $ventesParMoisRepQuery = Sale::where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->where('magasin_id', $magasin->id);
        
        if ($dateDebut && $dateFin) {
            $ventesParMoisRepQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
        }
        
        $ventesParMois = $ventesParMoisRepQuery->selectRaw('MONTH(created_at) as mois, SUM(montant_total) as total')
            ->groupBy('mois')
            ->orderBy('mois')
            ->pluck('total', 'mois');

        // Calcul du stock restant par mois pour le rapport magasin avec filtrage
        $achatsParMois = collect();
        $moisDebut = $dateDebut ? $dateDebut->month : 1;
        $moisFin = $dateFin ? $dateFin->month : 12;
        
        for ($mois = $moisDebut; $mois <= $moisFin; $mois++) {
            $stockRepMoisQuery = Product::where('magasin_id', $magasin->id)
                ->where('status', '1')
                ->whereMonth('created_at', '<=', $mois);
            
            if ($dateDebut && $dateFin) {
                $stockRepMoisQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
            }
            
            $stock_initial_mois = $stockRepMoisQuery->selectRaw('COALESCE(SUM(CAST(price AS DECIMAL(12,2)) * CAST(quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
            
            $vendusRepMoisQuery = SalesDetail::join('sales', 'sales.id', '=', 'sales_details.sale_id')
                ->join('products', 'products.id', '=', 'sales_details.product_id')
                ->where('sales.status', 'terminé')
                ->where('sales.payment_status', 'payé')
                ->where('sales.magasin_id', $magasin->id)
                ->whereMonth('sales.created_at', '<=', $mois);
            
            if ($dateDebut && $dateFin) {
                $vendusRepMoisQuery->whereBetween('sales.created_at', [$dateDebut, $dateFin]);
            }
            
            $vendus_jusqu_mois = $vendusRepMoisQuery->selectRaw('COALESCE(SUM(CAST(products.price AS DECIMAL(12,2)) * CAST(sales_details.quantity AS DECIMAL(12,2))), 0) as total')->value('total') ?? 0;
            
            $stock_restant_mois = $stock_initial_mois - $vendus_jusqu_mois;
            if ($stock_restant_mois > 0) {
                $achatsParMois[$mois] = $stock_restant_mois;
            }
        }

        $ventesParJourRepQuery = Sale::where('payment_status', 'payé')
            ->where('status', 'terminé')
            ->where('magasin_id', $magasin->id);
        
        if ($dateDebut && $dateFin) {
            $ventesParJourRepQuery->whereBetween('created_at', [$dateDebut, $dateFin]);
        } else {
            $ventesParJourRepQuery->whereBetween('created_at', [now()->subDays(30), now()]);
        }
        
        $ventesParJour = $ventesParJourRepQuery->selectRaw('DATE(created_at) as jour, SUM(montant_total) as total')
            ->groupBy('jour')
            ->orderBy('jour')
            ->pluck('total', 'jour');

        return view('magasin_dashboard', compact(
            'total_achats', 'total_ventes', 'total_depenses', 'total_gains',
            'clients', 'fournisseurs', 'products', 'products_expires', 'products_recents',
            'categories', 'depenses', 'ventesParMois', 'ventesParJour', 'achatsParMois', 
            'total_ravitaillements', 'vente_journaliere', 'depense_journaliere',
            'dateDebut', 'dateFin', 'magasin'
        ));
    }
}