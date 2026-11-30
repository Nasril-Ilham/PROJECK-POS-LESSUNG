<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id('id_order');
            $table->string('kode_order', 30)->unique();
            $table->foreignId('id_user')
                ->constrained('users', 'id_user')
                ->cascadeOnUpdate()
                ->restrictOnDelete(); // kasir yang punya transaksi tidak bisa dihapus
            $table->string('nama_pelanggan', 100)->nullable();
            $table->timestamp('waktu_order')->useCurrent();
            $table->enum('metode_bayar', ['Cash', 'QRIS']);
            $table->unsignedInteger('subtotal')->default(0);
            $table->unsignedInteger('total_bayar')->default(0);
            $table->unsignedInteger('uang_bayar')->default(0);
            $table->unsignedInteger('kembalian')->default(0);
            $table->enum('status_order', ['Diproses', 'Selesai'])->default('Diproses');
            $table->timestamps();

            $table->index(['status_order', 'waktu_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
