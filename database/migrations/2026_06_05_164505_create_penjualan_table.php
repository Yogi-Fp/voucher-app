<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('penjualan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('voucher_id')->constrained('vouchers')->onDelete('restrict');
            $table->string('nama_voucher_snapshot'); // snapshot nama saat transaksi
            $table->decimal('harga_saat_dijual', 15, 2); // snapshot harga saat transaksi
            $table->integer('jumlah');
            $table->decimal('total', 15, 2);
            $table->date('tanggal');
            $table->time('jam');
            $table->text('catatan')->nullable();
            $table->timestamps();

            $table->index('tanggal');
            $table->index(['tanggal', 'voucher_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('penjualan');
    }
};