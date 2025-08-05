<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama produk');
            $table->string('sku')->unique()->comment('Kode produk/SKU');
            $table->string('barcode')->nullable()->unique()->comment('Kode barcode');
            $table->text('description')->nullable()->comment('Deskripsi produk');
            $table->foreignId('category_id')->constrained();
            $table->string('color')->nullable()->comment('Warna produk');
            $table->string('size')->nullable()->comment('Ukuran/volume produk');
            $table->decimal('selling_price', 10, 2)->comment('Harga jual');
            $table->decimal('purchase_price', 10, 2)->default(0)->comment('Harga beli/produksi');
            $table->integer('current_stock')->default(0)->comment('Stok saat ini');
            $table->integer('minimum_stock')->default(0)->comment('Stok minimum');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Status produk');
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('sku');
            $table->index('barcode');
            $table->index('category_id');
            $table->index('status');
            $table->index('current_stock');
            $table->index('minimum_stock');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};