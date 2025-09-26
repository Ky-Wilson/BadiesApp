<?php

namespace Database\Seeders;

use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            'gérer les utilisateurs',
            'gérer les rôles',
            'gérer les clients',
            'gérer les fournisseurs',
            'gérer les magasins',
            'gérer les dépenses',
            'gérer les produits',
            'gérer les catégories',
            'gérer les unités de produits',
            'gérer les marques',
            'gérer les retours d\'achat',
            'gérer les retours de vente',
            'gérer les transferts',
            'gérer les ventes',
            'gérer les paramètres',
            'gérer les achats',
            'pos',
         ];
 
         foreach ($permissions as $permission) {
            Permission::create(['name' => $permission]);
          }
    }
}
