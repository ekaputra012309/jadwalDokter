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
        Schema::create('dokters', function (Blueprint $table) {
            $table->id();
            $table->string('nama_dokter');
            $table->string('nama_singkat')->nullable();
            $table->string('keterangan')->nullable();
            $table->unsignedBigInteger('poli_id');
            $table->unsignedBigInteger('user_id');
            $table->enum('status', ['0', '1'])->default('1')->comment('0 = nonaktif, 1 = aktif');
            $table->string('foto')->nullable();
    
            $table->timestamps();
            $table->foreign('poli_id')->references('id')->on('polikliniks');
            $table->foreign('user_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dokters');
    }
};
