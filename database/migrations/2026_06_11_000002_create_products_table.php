<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kategori_id')->constrained('categories')->cascadeOnUpdate()->restrictOnDelete();
            $table->string('nama_produk');
            $table->string('slug')->unique();
            $table->unsignedInteger('harga');
            $table->string('deskripsi_singkat', 220);
            $table->longText('deskripsi_lengkap');
            $table->text('komposisi')->nullable();
            $table->string('gambar')->nullable();
            $table->boolean('status')->default(true);
            $table->boolean('is_best_seller')->default(false);
            $table->boolean('is_recommended')->default(false);
            $table->timestamps();

            $table->index(['status', 'is_best_seller', 'is_recommended']);
            $table->index(['kategori_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
