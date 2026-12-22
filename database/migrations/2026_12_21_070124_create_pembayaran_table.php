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
        Schema::create('pembayaran', function (Blueprint $table) {
            $table->increments('id_pembayaran');
            $table->unsignedInteger('id_pesanan')->unique();
            $table->decimal('jumlah', 12, 2);
            $table->decimal('komisi', 12, 2)->comment('10% dari tarif');
            $table->decimal('pendapatan_mitra', 12, 2)->comment('90% dari tarif');
            $table->string('status', 20)->default('ditampung')->comment('ditampung/dicairkan');
            $table->dateTime('tanggal_bayar');

            $table->foreign('id_pesanan')
                ->references('id_pesanan')
                ->on('pesanan')
                ->cascadeOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
    }
};
