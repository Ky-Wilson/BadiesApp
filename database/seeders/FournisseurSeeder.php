<?php

namespace Database\Seeders;

use App\Models\Fournisseur;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class FournisseurSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $fournisseur1 = Fournisseur::create([
            'name' => 'Fournisseur Yao',
            'email' => 'fournisseur1@gmail.com',
            'phone' => '225072201235',
            'address' => 'Bonoua',
        ]);
        $fournisseur2 = Fournisseur::create([
            'name' => 'Fournisseur WATO',
            'email' => 'fournisseur2@gmail.com',
            'phone' => '225082201235',
            'address' => 'Tiebissou',
        ]);
        $fournisseur3 = Fournisseur::create([
            'name' => 'Konan Christelle',
            'email' => 'fournisseur3@gmail.com',
            'phone' => '225772201235',
            'address' => 'Angré, Chateau',
        ]);
    }
}
