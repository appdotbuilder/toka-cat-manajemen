<?php

namespace Database\Seeders;

use App\Models\Unit;
use Illuminate\Database\Seeder;

class UnitsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $units = [
            ['name' => 'Liter', 'symbol' => 'L', 'description' => 'Satuan volume untuk cairan'],
            ['name' => 'Kilogram', 'symbol' => 'kg', 'description' => 'Satuan berat'],
            ['name' => 'Piece', 'symbol' => 'pcs', 'description' => 'Satuan per buah'],
            ['name' => 'Meter', 'symbol' => 'm', 'description' => 'Satuan panjang'],
            ['name' => 'Roll', 'symbol' => 'roll', 'description' => 'Satuan gulungan'],
            ['name' => 'Kaleng', 'symbol' => 'kaleng', 'description' => 'Satuan kemasan kaleng'],
            ['name' => 'Galon', 'symbol' => 'galon', 'description' => 'Satuan kemasan galon'],
        ];

        foreach ($units as $unit) {
            Unit::create($unit);
        }
    }
}