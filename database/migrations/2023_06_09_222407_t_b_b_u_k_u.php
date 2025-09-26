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
        Schema::create('tbbuku', function (Blueprint $table) {
            $table->bigIncrements('id_buku');
            $table->string('nama_buku');
            $table->integer('id_penerbit')->nullable();
            $table->string('rak_buku');
            $table->date('tgl_masuk');
            $table->string('foto')->nullable();
            $table->string('tahun_buku')->nullable();
            $table->string('penerbit')->nullable();
            $table->string('kategori_buku');
            $table->string('sinopsis')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbbuku');
    }
};
