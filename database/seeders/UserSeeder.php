<?php

namespace Database\Seeders;

use App\Models\Magasin;
use App\Models\Role;
use App\Models\User;
use App\Models\Permission;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Récupérer les rôles
        $adminRole = Role::where('name', 'Administrateur')->first();
        $caissiereRole = Role::where('name', 'Caissiere')->first();
        $gestionnaireRole = Role::where('name', 'Gestionnaire')->first();

        // Récupérer les magasins
        $magasin1 = Magasin::where('name', 'TIEROU')->first();
        $magasin2 = Magasin::where('name', 'BADIE')->first();

        // Récupérer les permissions pour chaque rôle
        $adminPermissions = Permission::whereIn('name', [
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
        ])->pluck('id');

        $caissierePermissions = Permission::whereIn('name', [
            'gérer les ventes',
            'gérer les retours de vente',
            'pos',
        ])->pluck('id');

        $gestionnairePermissions = Permission::whereIn('name', [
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
            'gérer les achats',
        ])->pluck('id');

        // Créer les utilisateurs
        $admin = User::create([
            'code' => 'AD2007',
            'name' => 'Admin',
            'nom' => 'YOCOLY',
            'prenom' => 'Aboulay',
            'telephone' => '0707267572',
            'email' => 'admin@gmail.com',
            'password' => bcrypt('123456789'),
            'role_id' => $adminRole->id,
            'magasin_id' => null,
        ]);

        $caisseTierou = User::create([
            'code' => 'KOU087',
            'name' => 'Caissiere',
            'nom' => 'KOUA',
            'prenom' => 'CHRISTELLE',
            'telephone' => '0776650188',
            'email' => 'caissiere@gmail.com',
            'password' => bcrypt('123456789'),
            'role_id' => $caissiereRole->id,
            'magasin_id' => $magasin1->id,
        ]);

        $gestionnaireTierou = User::create([
            'code' => 'COU229',
            'name' => 'Gestionnaire',
            'nom' => 'Coulibaly',
            'prenom' => 'Yaya',
            'telephone' => '0575650188',
            'email' => 'gestionnaire@gmail.com',
            'password' => bcrypt('123456789'),
            'role_id' => $gestionnaireRole->id,
            'magasin_id' => $magasin1->id,
        ]);

        $caisseBadie = User::create([
            'code' => 'YV771',
            'name' => 'Caissiere',
            'nom' => 'YVES',
            'prenom' => 'SAM',
            'telephone' => '0786650188',
            'email' => 'caissiere2@gmail.com',
            'password' => bcrypt('123456789'),
            'role_id' => $caissiereRole->id,
            'magasin_id' => $magasin2->id,
        ]);

        $gestionnaireBadie = User::create([
            'code' => 'YA632',
            'name' => 'Gestionnaire',
            'nom' => 'YAO',
            'prenom' => 'Cesar',
            'telephone' => '0875650188',
            'email' => 'gestionnaire2@gmail.com',
            'password' => bcrypt('123456789'),
            'role_id' => $gestionnaireRole->id,
            'magasin_id' => $magasin2->id,
        ]);

        // Assigner les permissions aux rôles
        $adminRole->permissions()->sync($adminPermissions);
        $caissiereRole->permissions()->sync($caissierePermissions);
        $gestionnaireRole->permissions()->sync($gestionnairePermissions);
    }
}
