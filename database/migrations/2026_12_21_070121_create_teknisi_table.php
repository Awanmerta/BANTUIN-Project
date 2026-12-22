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
        Schema::create('teknisi', function (Blueprint $table) {
            $table->increments('id_teknisi');
            $table->unsignedInteger('id_akun')->unique();
            $table->unsignedInteger('id_kategori');
            $table->string('keahlian', 150);
            $table->decimal('tarif', 12, 2);
            $table->string('lokasi', 100)->comment('Koordinat lokasi');
            $table->string('ketersediaan', 20)->default('tersedia')->comment('tersedia/tidak');
            $table->string('dokumen', 255)->nullable()->comment('Path dokumen persyaratan');
            $table->string('video_portofolio', 255)->nullable()->comment('Path video');
            $table->string('status_verifikasi', 20)->default('menunggu')->comment('menunggu/terverifikasi/ditolak');

            $table->foreign('id_akun')
                ->references('id_akun')
                ->on('akun')
                ->cascadeOnDelete();

            $table->foreign('id_kategori')
                ->references('id_kategori')
                ->on('kategori')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('teknisi');
    }
};
