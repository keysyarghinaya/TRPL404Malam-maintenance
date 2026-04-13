<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

// Migration: create_domba_table
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('domba', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_ear_tag')->unique()->comment('Nomor unik pada ear tag domba');
            $table->string('nama')->nullable();
            $table->enum('jenis_kelamin', ['jantan', 'betina']);
            $table->string('ras')->comment('Contoh: Merino, Garut, Ekor Tipis');
            $table->date('tanggal_lahir');
            $table->decimal('berat_badan', 8, 2)->comment('Dalam satuan kg');
            $table->decimal('tinggi_badan', 8, 2)->nullable()->comment('Dalam satuan cm');
            $table->foreignId('induk_jantan_id')->nullable()->constrained('domba')->nullOnDelete();
            $table->foreignId('induk_betina_id')->nullable()->constrained('domba')->nullOnDelete();
            $table->text('catatan_kesehatan')->nullable();
            $table->enum('status', ['aktif', 'dijual', 'mati'])->default('aktif');
            $table->string('foto')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('domba');
    }
};
