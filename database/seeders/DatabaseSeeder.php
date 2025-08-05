<?php

namespace Database\Seeders;

use App\Models\User;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            UnitsSeeder::class,
            CategoriesSeeder::class,
            SuppliersSeeder::class,
            CustomersSeeder::class,
            UsersSeeder::class,
            RawMaterialsSeeder::class,
            ProductsSeeder::class,
        ]);
    }
}
