<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $tables = [
            'users', 'roles', 'permissions', 'magasins', 'products', 'categories', 'brands', 'units', 'clients',
            'fournisseurs', 'sales', 'sales_details', 'return_products', 'purchases', 'purchases_details', 
            'depenses', 'depenses_categories', 'notifications', 'reports', 'stock_alerts', 'logs', 
            'transferts', 'ravitaillements', 'details_ravitaillements', 'settings'
        ];
    
        foreach ($tables as $table) {
            Schema::table($table, function (Blueprint $table) {
                if (!Schema::hasColumn($table->getTable(), 'synced')) {
                    $table->boolean('synced')->default(false);
                }
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('tables', function (Blueprint $table) {
            //
        });
    }
};
