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
        Schema::create('pesanans', function (Blueprint $table) {

            $table->id();

            // Customer yang membeli
            $table->foreignId('user_id')
                  ->constrained()
                  ->cascadeOnDelete();

            // Produk yang dibeli
            $table->foreignId('produk_id')
                  ->constrained('produk')
                  ->cascadeOnDelete();

            // Jumlah yang dibeli
            $table->integer('jumlah_beli');

            // Total pembayaran
            $table->decimal('total_harga', 12, 2);

            // Status pesanan
            $table->string('status')
                  ->default('Menunggu Pembayaran');

            $table->timestamps();

        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanans');
    }
};