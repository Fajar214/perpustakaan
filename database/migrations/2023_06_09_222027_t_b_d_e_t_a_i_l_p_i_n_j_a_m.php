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
        Schema::create('tbdetailpinjam', function (Blueprint $table) {
            $table->bigIncrements('id_detailpinjam');
            $table->integer('id_buku');
            $table->integer('id_pinjam');
            $table->string('nominal_denda');
            $table->date('tgl_kembali');
            $table->rememberToken();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tbdetailpinjam');
    }
};
