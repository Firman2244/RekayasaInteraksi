<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaksi_topup', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rekening_id')->constrained('rekening')->cascadeOnDelete();
            $table->string('tujuan', 50);
            $table->string('nomor_tujuan', 30);
            $table->unsignedBigInteger('nominal');
            $table->unsignedBigInteger('biaya_admin');
            $table->string('status', 20);          // berhasil | gagal
            $table->string('status_dana', 30);     // terpotong | tidak_terpotong
            $table->string('penyebab')->nullable();
            $table->string('no_referensi', 30)->nullable()->unique();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaksi_topup');
    }
};
