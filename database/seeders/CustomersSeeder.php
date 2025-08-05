<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;

class CustomersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'PT Konstruksi Bangunan',
                'email' => 'purchasing@konstruksi.com',
                'phone' => '021-111222333',
                'address' => 'Jakarta Pusat, DKI Jakarta',
                'notes' => 'Customer korporat - volume besar',
            ],
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@gmail.com',
                'phone' => '081234567890',
                'address' => 'Jl. Mawar No. 15, Jakarta Timur',
                'notes' => 'Customer retail reguler',
            ],
            [
                'name' => 'Kontraktor Wijaya',
                'email' => 'wijaya.contractor@yahoo.com',
                'phone' => '0812345678901',
                'address' => 'Bogor, Jawa Barat',
                'notes' => 'Kontraktor untuk proyek rumah',
            ],
            [
                'name' => 'Toko Cat Murah',
                'email' => 'info@catmurah.com',
                'phone' => '021-999888777',
                'address' => 'Tangerang Selatan, Banten',
                'notes' => 'Reseller cat lokal',
            ],
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}