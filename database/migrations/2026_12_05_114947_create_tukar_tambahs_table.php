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
        Schema::create('tukar_tambah', function (Blueprint $table) {
            $table->id();

            // Data Pelanggan
            $table->string('nama');
            $table->string('no_whatsapp', 20);
            $table->string('email')->nullable();

            // Informasi iPhone Lama
            $table->string('model_lama');
            $table->string('storage');
            $table->unsignedTinyInteger('battery_health');
            $table->string('warna')->nullable();
            $table->enum('kondisi_fisik', [
                'Sangat Baik',
                'Baik',
                'Cukup',
                'Rusak'
            ]);
            $table->enum('kelengkapan', [
                'Lengkap',
                'Unit Saja',
                'Sebagian'
            ]);
            $table->text('kondisi_fungsi')->nullable();
            $table->json('foto_iphone')->nullable();

            // iPhone Tujuan
            $table->string('model_tujuan');
            $table->string('storage_tujuan');

            // Informasi Tambahan
            $table->text('catatan')->nullable();

            // Status Pengajuan
            $table->enum('status', [
                'Menunggu',
                'Diproses',
                'Disetujui',
                'Ditolak'
            ])->default('Menunggu');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tukar_tambah');
    }
};
