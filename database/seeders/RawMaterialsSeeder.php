<?php

namespace Database\Seeders;

use App\Models\RawMaterial;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class RawMaterialsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $literUnit = Unit::where('symbol', 'L')->first();
        $kgUnit = Unit::where('symbol', 'kg')->first();
        $pcsUnit = Unit::where('symbol', 'pcs')->first();

        $rawMaterials = [
            [
                'name' => 'Cat Dasar Putih',
                'description' => 'Cat dasar warna putih untuk mixing',
                'unit_id' => $literUnit->id,
                'current_stock' => 150.5,
                'minimum_stock' => 50.0,
                'purchase_price' => 45000,
            ],
            [
                'name' => 'Pigment Warna Merah',
                'description' => 'Pigment untuk pewarna merah',
                'unit_id' => $kgUnit->id,
                'current_stock' => 25.0,
                'minimum_stock' => 10.0,
                'purchase_price' => 85000,
            ],
            [
                'name' => 'Pigment Warna Biru',
                'description' => 'Pigment untuk pewarna biru',
                'unit_id' => $kgUnit->id,
                'current_stock' => 18.5,
                'minimum_stock' => 10.0,
                'purchase_price' => 90000,
            ],
            [
                'name' => 'Thinner A',
                'description' => 'Thinner grade A untuk pengencer',
                'unit_id' => $literUnit->id,
                'current_stock' => 75.0,
                'minimum_stock' => 30.0,
                'purchase_price' => 25000,
            ],
            [
                'name' => 'Kuas 2 inch',
                'description' => 'Kuas berkualitas baik ukuran 2 inch',
                'unit_id' => $pcsUnit->id,
                'current_stock' => 45,
                'minimum_stock' => 20,
                'purchase_price' => 15000,
            ],
            [
                'name' => 'Kuas 4 inch',
                'description' => 'Kuas berkualitas baik ukuran 4 inch',
                'unit_id' => $pcsUnit->id,
                'current_stock' => 8,
                'minimum_stock' => 15,
                'purchase_price' => 25000,
            ],
        ];

        foreach ($rawMaterials as $material) {
            RawMaterial::create($material);
        }
    }
}