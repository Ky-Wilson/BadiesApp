<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cat1 = Category::create([
            'name' => 'Viande de PORC',
            'magasin_id' => 1,
        ]);
        $cat2 = Category::create([
            'name' => 'Viande de Brousse',
            'magasin_id' => 1,
        ]);
        $cat3 = Category::create([
            'name' => 'Viande de Boeuf',
            'magasin_id' => 1,
        ]);
        $cat4 = Category::create([
            'name' => 'Poisson Cape',
            'magasin_id' => 1,
        ]);
        $cat5 = Category::create([
            'name' => 'Jus de fruits',
            'magasin_id' => 2,
        ]);
        $cat6 = Category::create([
            'name' => 'Boissons',
            'magasin_id' => 2,
        ]);
        $cat7 = Category::create([
            'name' => 'Aliments frais',
            'magasin_id' => 2,
        ]);
        $cat8 = Category::create([
            'name' => 'Nourriture Bébé',
            'magasin_id' => 2,
        ]);
    }
}
