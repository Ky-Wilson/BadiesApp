<?php

namespace App\Services;

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class DatabaseSyncService
{
    /**
     * Vérifie si le serveur distant est accessible.
     */
    private function isInternetAvailable(): bool
    {
        try {
            $response = Http::timeout(3)->get('https://badieservices.ci');
            return $response->successful();
        } catch (\Exception $e) {
            Log::error("Échec de la vérification de la connexion Internet : " . $e->getMessage());
            return false;
        }
    }

    /**
     * Synchronise les données locales vers la base distante.
     */
    public function syncData()
    {
        if (!$this->isInternetAvailable()) {
            Log::warning("Connexion Internet indisponible. Synchronisation annulée.");
            return;
        }

        // Liste des tables à synchroniser
        $tables = [
            'users', 'roles', 'permissions', 'magasins', 'products', 'categories', 'brands', 'units', 'clients',
            'fournisseurs', 'sales', 'sales_details', 'return_products', 'purchases', 'purchases_details', 
            'depenses', 'depenses_categories', 'notifications', 'reports', 'stock_alerts', 'logs', 
            'transferts', 'ravitaillements', 'details_ravitaillements', 'settings'
        ];

        foreach ($tables as $table) {
            $this->syncTable($table);
        }
    }

    /**
     * Synchronise une table spécifique.
     */
    private function syncTable(string $table)
    {
        try {
            DB::connection('mysql')->table($table)->orderBy('id')->chunk(500, function ($rows) use ($table) {
                $data = $rows->map(function ($row) {
                    return (array) $row;
                })->toArray();

                DB::connection('remote_mysql')->table($table)->upsert($data, ['id']);

                // Marquer les données comme synchronisées
                DB::connection('mysql')->table($table)->whereIn('id', array_column($data, 'id'))->update(['synced' => true]);
            });

            Log::info("Synchronisation réussie pour la table : $table");
        } catch (\Exception $e) {
            Log::error("Erreur lors de la synchronisation de la table $table : " . $e->getMessage());
        }
    }
}
