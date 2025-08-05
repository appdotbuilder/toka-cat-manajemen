<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Category;
use Illuminate\Database\Seeder;

class ProductsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $catTembok = Category::where('name', 'Cat Tembok')->first();
        $catKayu = Category::where('name', 'Cat Kayu')->first();
        $catBesi = Category::where('name', 'Cat Besi')->first();
        $alatKuas = Category::where('name', 'Alat Kuas')->first();

        $products = [
            [
                'name' => 'Cat Tembok Putih Premium 1L',
                'sku' => 'CT-PUT-1L-001',
                'barcode' => '8901234567890',
                'description' => 'Cat tembok berkualitas tinggi warna putih',
                'category_id' => $catTembok->id,
                'color' => 'Putih',
                'size' => '1L',
                'selling_price' => 75000,
                'purchase_price' => 55000,
                'current_stock' => 25,
                'minimum_stock' => 10,
            ],
            [
                'name' => 'Cat Tembok Putih Premium 5L',
                'sku' => 'CT-PUT-5L-001',
                'barcode' => '8901234567891',
                'description' => 'Cat tembok berkualitas tinggi warna putih',
                'category_id' => $catTembok->id,
                'color' => 'Putih',
                'size' => '5L',
                'selling_price' => 350000,
                'purchase_price' => 275000,
                'current_stock' => 15,
                'minimum_stock' => 5,
            ],
            [
                'name' => 'Cat Tembok Biru Laut 1L',
                'sku' => 'CT-BIR-1L-001',
                'barcode' => '8901234567892',
                'description' => 'Cat tembok warna biru laut yang menenangkan',
                'category_id' => $catTembok->id,
                'color' => 'Biru Laut',
                'size' => '1L',
                'selling_price' => 85000,
                'purchase_price' => 65000,
                'current_stock' => 12,
                'minimum_stock' => 8,
            ],
            [
                'name' => 'Cat Kayu Natural Coklat 1L',
                'sku' => 'CK-COK-1L-001',
                'barcode' => '8901234567893',
                'description' => 'Cat kayu dengan finishing natural coklat',
                'category_id' => $catKayu->id,
                'color' => 'Coklat Natural',
                'size' => '1L',
                'selling_price' => 95000,
                'purchase_price' => 72000,
                'current_stock' => 8,
                'minimum_stock' => 10,
            ],
            [
                'name' => 'Cat Anti Karat Merah 1L',
                'sku' => 'CB-MER-1L-001',
                'barcode' => '8901234567894',
                'description' => 'Cat anti karat untuk besi dan logam warna merah',
                'category_id' => $catBesi->id,
                'color' => 'Merah',
                'size' => '1L',
                'selling_price' => 125000,
                'purchase_price' => 95000,
                'current_stock' => 6,
                'minimum_stock' => 8,
            ],
            [
                'name' => 'Kuas Premium 2 inch',
                'sku' => 'KUS-2IN-001',
                'barcode' => '8901234567895',
                'description' => 'Kuas berkualitas tinggi untuk hasil optimal',
                'category_id' => $alatKuas->id,
                'color' => null,
                'size' => '2 inch',
                'selling_price' => 25000,
                'purchase_price' => 18000,
                'current_stock' => 30,
                'minimum_stock' => 15,
            ],
            [
                'name' => 'Kuas Premium 4 inch',
                'sku' => 'KUS-4IN-001',
                'barcode' => '8901234567896',
                'description' => 'Kuas besar berkualitas tinggi untuk area luas',
                'category_id' => $alatKuas->id,
                'color' => null,
                'size' => '4 inch',
                'selling_price' => 45000,
                'purchase_price' => 32000,
                'current_stock' => 4,
                'minimum_stock' => 12,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}