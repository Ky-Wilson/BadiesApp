<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;

class SettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('settings')->insert([
            'entreprise' => 'BADIESERVICES',
            'logo' => 'assets/img/logo.png',
            'no_telephone' => '+225 07 79 24 02 68 ',
            'no_telephone2' => '05 02 40 94 82',
            'email' => 'badieservices@gmail.com',
            'email2' => '',
            'horaires' => 'Lundi - Vendredi : 9h00 - 18h00',
            'adresse' => 'Côte d\'Ivoire, Daloa',
            'adresse2' => '',
            'created_at' => now(),
            'updated_at' => now(),
        ]);
    }
}
