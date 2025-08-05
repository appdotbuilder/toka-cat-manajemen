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
        Schema::create('sales', function (Blueprint $table) {
            $table->id();
            $table->string('invoice_number')->unique()->comment('Nomor invoice/struk');
            $table->date('sale_date')->comment('Tanggal penjualan');
            $table->foreignId('customer_id')->nullable()->constrained();
            $table->foreignId('user_id')->constrained();
            $table->decimal('subtotal', 12, 2)->comment('Subtotal sebelum pajak/diskon');
            $table->decimal('tax_amount', 10, 2)->default(0)->comment('Jumlah pajak');
            $table->decimal('discount_amount', 10, 2)->default(0)->comment('Jumlah diskon');
            $table->decimal('total_amount', 12, 2)->comment('Total akhir');
            $table->enum('payment_method', ['cash', 'transfer', 'card'])->comment('Metode pembayaran');
            $table->decimal('paid_amount', 12, 2)->comment('Jumlah yang dibayar');
            $table->decimal('change_amount', 10, 2)->default(0)->comment('Jumlah kembalian');
            $table->enum('status', ['completed', 'cancelled', 'refunded'])->default('completed')->comment('Status penjualan');
            $table->text('notes')->nullable()->comment('Catatan penjualan');
            $table->timestamps();
            
            // Indexes
            $table->index('invoice_number');
            $table->index('sale_date');
            $table->index('customer_id');
            $table->index('user_id');
            $table->index('status');
            $table->index(['sale_date', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};