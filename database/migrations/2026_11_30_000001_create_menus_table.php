<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('menus', function (Blueprint $table) {
            $table->id('id_menu');
            $table->string('nama_menu', 100);
            $table->string('kategori', 50)->index();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga'); // Rupiah, tanpa desimal
            $table->string('foto')->nullable(); // path file, mis. "menus/kopi-susu.jpg"
            $table->boolean('status_tersedia')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('menus');
    }
};
