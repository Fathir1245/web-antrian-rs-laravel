<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('dokter_detail', function (Blueprint $table) {
            $table->id('id_dokter');
            $table->unsignedBigInteger('id_poli');
            $table->string('spesialisasi', 100)->nullable();
            $table->string('jadwal_praktik', 255)->nullable();
            $table->timestamps();

            // Relasi ke users (dokter)
            $table->foreign('id_dokter')->references('id_user')->on('users')->onDelete('cascade');

            // Relasi ke poli
            $table->foreign('id_poli')->references('id_poli')->on('poli')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokter_detail');
    }
};
