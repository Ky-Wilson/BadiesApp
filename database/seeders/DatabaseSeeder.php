<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Database\Seeders\RoleSeeder;
use Database\Seeders\UnitSeeder;
use Database\Seeders\UserSeeder;
use Database\Seeders\BrandSeeder;
use Database\Seeders\MagasinSeeder;
use Database\Seeders\CategorySeeder;
use Database\Seeders\SettingsSeeder;
use Database\Seeders\PermissionSeeder;
use Database\Seeders\FournisseurSeeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $this->call(MagasinSeeder::class);
        $this->call(PermissionSeeder::class);
        $this->call(RoleSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(CategorySeeder::class);
        $this->call(FournisseurSeeder::class);
        $this->call(UnitSeeder::class);
        $this->call(BrandSeeder::class);
        $this->call(DepensesCategorySeeder::class);
        $this->call(SettingsSeeder::class);
    }
}
