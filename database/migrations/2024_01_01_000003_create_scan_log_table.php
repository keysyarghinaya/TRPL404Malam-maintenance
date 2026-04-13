<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: create_scan_log_table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('scan_log', function (Blueprint $table) {
            $table->id();
            $table->string('hasil_ocr')->comment('Teks hasil pembacaan OCR dari kamera');
            $table->foreignId('domba_id')->nullable()->constrained('domba')->nullOnDelete()->comment('Domba yang teridentifikasi');
            $table->boolean('berhasil_identifikasi')->default(false);
            $table->decimal('tingkat_akurasi', 5, 2)->nullable()->comment('Persentase akurasi OCR');
            $table->string('ip_raspberry_pi')->nullable();
            $table->string('foto_scan')->nullable()->comment('Path foto hasil scan dari kamera');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('scan_log');
    }
};
