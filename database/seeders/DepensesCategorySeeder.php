<?php

namespace Database\Seeders;

use App\Models\DepensesCategory;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DepensesCategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $cat1 = DepensesCategory::create([
            'name' => 'Loyer',
        ]);
        $cat2 = DepensesCategory::create([
            'name' => 'Facture CIE',
        ]);
        $cat3 = DepensesCategory::create([
            'name' => 'Facture SODECI',
        ]);
    }
}
