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
        Schema::create('raw_materials', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama bahan baku');
            $table->text('description')->nullable()->comment('Deskripsi bahan baku');
            $table->foreignId('unit_id')->constrained();
            $table->decimal('current_stock', 10, 2)->default(0)->comment('Stok saat ini');
            $table->decimal('minimum_stock', 10, 2)->default(0)->comment('Stok minimum untuk notifikasi');
            $table->decimal('purchase_price', 10, 2)->default(0)->comment('Harga beli terakhir');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Status bahan baku');
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('unit_id');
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
        Schema::dropIfExists('raw_materials');
    }
};