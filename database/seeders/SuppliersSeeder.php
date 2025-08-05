<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;

class SuppliersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $suppliers = [
            [
                'name' => 'PT Nippon Paint Indonesia',
                'email' => 'info@nipponpaint.co.id',
                'phone' => '021-123456789',
                'address' => 'Jakarta Selatan, DKI Jakarta',
                'notes' => 'Supplier utama cat premium',
            ],
            [
                'name' => 'CV Dulux Distributor',
                'email' => 'sales@dulux-dist.com',
                'phone' => '021-987654321',
                'address' => 'Tangerang, Banten',
                'notes' => 'Distributor resmi Dulux',
            ],
            [
                'name' => 'Toko Kuas Sejahtera',
                'email' => 'order@kuassejahtera.com',
                'phone' => '021-555666777',
                'address' => 'Bekasi, Jawa Barat',
                'notes' => 'Supplier alat-alat pengecatan',
            ],
            [
                'name' => 'UD Maju Jaya Chemical',
                'email' => 'majujaya@chemical.id',
                'phone' => '021-444333222',
                'address' => 'Depok, Jawa Barat',
                'notes' => 'Supplier bahan kimia cat',
            ],
        ];

        foreach ($suppliers as $supplier) {
            Supplier::create($supplier);
        }
    }
}