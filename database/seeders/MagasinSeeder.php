<?php

namespace Database\Seeders;

use App\Models\Magasin;
use Illuminate\Database\Seeder;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class MagasinSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $magasins = [
            [
                'image' => 'assets/img/store/store-01.png',
                'name' => 'TIEROU',
                'location' => 'Abidjan, Cocody',
                'contact' => '0875650188',
                'manager_id' => 3,
            ],
            [
                'image' => 'assets/img/store/store-02.png',
                'name' => 'BADIE',
                'location' => 'Abidjan, Bassam',
                'contact' => '2720202121',
                'manager_id' => 5,
            ],
         ];
 
         foreach ($magasins as $magasin) {
            Magasin::create($magasin);
          }
    }
}
