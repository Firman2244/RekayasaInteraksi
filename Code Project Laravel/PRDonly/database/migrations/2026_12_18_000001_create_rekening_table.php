<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rekening', function (Blueprint $table) {
            $table->id();
            $table->string('nama_pemilik');
            $table->string('nomor_rekening', 30);
            $table->string('jenis', 50)->default('Rekening Tabungan');
            $table->unsignedBigInteger('total_saldo');
            $table->unsignedBigInteger('saldo_minimal');
            $table->unsignedBigInteger('biaya_admin');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rekening');
    }
};
