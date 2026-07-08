<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
       Schema::create('bukus', function (Blueprint $table) {
            $table->id(); // Primary Key
            $table->string('judul'); // Teks pendek
            $table->string('pengarang'); // Teks pendek
            $table->integer('tahun_terbit'); // Angka
            $table->text('sinopsis')->nullable(); // Teks panjang (boleh kosong)
            $table->timestamps(); // created_at & updated_at
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('bukus');
    }
};
