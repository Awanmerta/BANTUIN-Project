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
        Schema::create('pesanan', function (Blueprint $table) {
            $table->increments('id_pesanan');
            $table->unsignedInteger('id_akun');
            $table->unsignedInteger('id_teknisi');
            $table->dateTime('jadwal');
            $table->string('alamat', 255);
            $table->decimal('total_tarif', 12, 2);
            $table->string('status', 20)->default('menunggu')->comment('menunggu/dikerjakan/selesai');
            $table->string('bukti', 255)->nullable()->comment('Path foto/video');

            $table->foreign('id_akun')
                ->references('id_akun')
                ->on('akun')
                ->cascadeOnDelete();

            $table->foreign('id_teknisi')
                ->references('id_teknisi')
                ->on('teknisi')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pesanan');
    }
};
