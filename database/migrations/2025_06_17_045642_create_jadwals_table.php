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
        Schema::create('jadwal_headers', function (Blueprint $table) {
            $table->id();
            $table->datetime('tanggal')->nullable();
            $table->enum('template', ['0', '1'])->default('0')->comment('0 = No, 1 = Yes');
            $table->string('nama_template')->nullable();
            $table->enum('holiday', ['0', '1'])->default('0')->comment('0 = No, 1 = Yes');
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->timestamps();
        });

        Schema::create('jadwal_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jadwal_header_id')->constrained('jadwal_headers')->onDelete('cascade');
            $table->foreignId('dokter_id')->constrained('dokters')->onDelete('cascade');
            $table->foreignId('poli_id')->constrained('polikliniks')->onDelete('cascade');
            $table->time('mulai')->nullable();
            $table->time('selesai')->nullable();
            $table->integer('order')->default(0);
            $table->enum('info', ['0', '1', '2', '3'])->default('0')->comment('0 = Praktek, 1 = Perjanjian, 2 = Tidak Praktek, 3 = Hide');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jadwal_headers');
        Schema::dropIfExists('jadwal_details');
    }
};
