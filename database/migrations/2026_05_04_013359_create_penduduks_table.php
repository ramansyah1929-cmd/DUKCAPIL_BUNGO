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
    Schema::create('penduduks', function (Blueprint $table) {
        $table->id();
        $table->bigInteger('jumlah_penduduk');
        $table->bigInteger('laki_laki');
        $table->bigInteger('perempuan');
        $table->text('sumber')->nullable();
        $table->timestamps();
    });
}
};