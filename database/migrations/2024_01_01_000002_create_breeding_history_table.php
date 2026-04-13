<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: create_breeding_history_table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('breeding_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('domba_jantan_id')->constrained('domba');
            $table->foreignId('domba_betina_id')->constrained('domba');
            $table->date('tanggal_kawin');
            $table->decimal('skor_rekomendasi_ai', 5, 2)->nullable()->comment('Skor 0-100 dari AI');
            $table->text('alasan_rekomendasi')->nullable()->comment('Penjelasan AI kenapa pasangan ini direkomendasikan');
            $table->decimal('koefisien_inbreeding', 5, 4)->nullable()->comment('Nilai 0.0000 - 1.0000');
            $table->enum('status', ['direkomendasikan', 'disetujui', 'ditolak', 'selesai'])->default('direkomendasikan');
            $table->foreignId('disetujui_oleh')->nullable()->constrained('users')->nullOnDelete();
            $table->date('tanggal_lahir_anak')->nullable();
            $table->integer('jumlah_anak')->nullable();
            $table->text('catatan')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('breeding_history');
    }
};
