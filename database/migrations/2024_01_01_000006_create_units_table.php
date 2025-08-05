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
        Schema::create('units', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('Nama satuan');
            $table->string('symbol')->comment('Simbol satuan');
            $table->text('description')->nullable()->comment('Deskripsi satuan');
            $table->enum('status', ['active', 'inactive'])->default('active')->comment('Status satuan');
            $table->timestamps();
            
            // Indexes
            $table->index('name');
            $table->index('symbol');
            $table->index('status');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('units');
    }
};