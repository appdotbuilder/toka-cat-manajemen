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
        Schema::create('raw_material_transactions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('raw_material_id')->constrained();
            $table->enum('type', ['in', 'out'])->comment('Tipe transaksi: masuk atau keluar');
            $table->decimal('quantity', 10, 2)->comment('Jumlah bahan');
            $table->decimal('unit_price', 10, 2)->nullable()->comment('Harga per unit (untuk stok masuk)');
            $table->decimal('total_price', 10, 2)->nullable()->comment('Total harga (untuk stok masuk)');
            $table->foreignId('supplier_id')->nullable()->constrained();
            $table->text('notes')->nullable()->comment('Catatan transaksi');
            $table->date('transaction_date')->comment('Tanggal transaksi');
            $table->foreignId('user_id')->constrained();
            $table->timestamps();
            
            // Indexes
            $table->index('raw_material_id');
            $table->index('type');
            $table->index('transaction_date');
            $table->index('supplier_id');
            $table->index('user_id');
            $table->index(['raw_material_id', 'transaction_date']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('raw_material_transactions');
    }
};