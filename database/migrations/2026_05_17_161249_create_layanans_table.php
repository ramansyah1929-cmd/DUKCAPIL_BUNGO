<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
   public function up()
{
    Schema::create('layanans', function (Blueprint $table) {
        $table->id();
        $table->string('judul');
        $table->string('slug')->unique();
        $table->string('gambar'); // Menyimpan path asset bawaan (misal: asset/image/akta kelahiran.png)
        $table->string('foto_detail')->nullable(); // Foto utama di halaman detail yang diisi oleh admin
        $table->timestamps();
    });
}

public function down()
{
    Schema::dropIfExists('layanans');
}
};