<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id('id_detail');
            $table->foreignId('id_order')
                ->constrained('orders', 'id_order')
                ->cascadeOnUpdate()
                ->cascadeOnDelete(); // hapus order => hapus detailnya
            $table->foreignId('id_menu')
                ->constrained('menus', 'id_menu')
                ->cascadeOnUpdate()
                ->restrictOnDelete(); // menu yang pernah terjual tidak bisa dihapus (pakai status_tersedia)
            $table->unsignedInteger('qty');
            $table->unsignedInteger('harga_satuan');  // snapshot harga saat transaksi
            $table->unsignedInteger('subtotal_item'); // qty * harga_satuan
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};
