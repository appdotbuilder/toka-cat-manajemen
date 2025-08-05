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
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama pelanggan');
            $table->string('email')->nullable()->comment('Email pelanggan');
            $table->string('phone')->nullable()->comment('Nomor telepon');
            $table->text('address')->nullable()->comment('Alamat pelanggan');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Status pelanggan');
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('email');
            $table->index('status');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};