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
        Schema::create('tbpinjam', function (Blueprint $table) {
            $table->bigIncrements('id_pinjam');
            $table->date('tgl_pinjam');
            $table->integer('id');
            $table->string('status');
            $table->string('jumlah');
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
        Schema::dropIfExists('tbpinjam');
    }
};
