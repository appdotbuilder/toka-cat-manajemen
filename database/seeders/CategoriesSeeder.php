<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategoriesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            ['name' => 'Cat Tembok', 'description' => 'Cat untuk dinding interior dan eksterior'],
            ['name' => 'Cat Kayu', 'description' => 'Cat khusus untuk material kayu'],
            ['name' => 'Cat Besi', 'description' => 'Cat anti karat untuk material logam'],
            ['name' => 'Cat Lantai', 'description' => 'Cat tahan lama untuk lantai'],
            ['name' => 'Cat Primer', 'description' => 'Cat dasar sebelum cat finishing'],
            ['name' => 'Cat Dekoratif', 'description' => 'Cat dengan efek khusus untuk dekorasi'],
            ['name' => 'Thinner & Solvent', 'description' => 'Pelarut dan pengencer cat'],
            ['name' => 'Alat Kuas', 'description' => 'Kuas dan roller untuk pengecatan'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}