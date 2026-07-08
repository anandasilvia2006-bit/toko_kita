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
        Schema::create('produk', function (Blueprint $table) {

    $table->id();

    $table->string('nama_produk');

    $table->integer('harga');

    $table->text('deskripsi')->nullable();

    $table->integer('stok')->default(0);

    $table->string('kategori');

    $table->integer('diskon')->default(0);

    $table->integer('harga_final')->default(0);

    $table->string('status')->default('Tersedia');

    $table->timestamps();

});

       
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('produk');
    }
};
