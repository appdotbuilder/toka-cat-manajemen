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
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama supplier');
            $table->string('email')->nullable()->comment('Email supplier');
            $table->string('phone')->nullable()->comment('Nomor telepon');
            $table->text('address')->nullable()->comment('Alamat supplier');
            $table->text('notes')->nullable()->comment('Catatan tambahan');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Status supplier');
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('status');
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};