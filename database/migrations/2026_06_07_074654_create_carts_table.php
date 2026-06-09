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
        Schema::create('cart', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');       // Siapa yang pinjam
        $table->foreignId('product_id')->constrained()->onDelete('cascade');  // Barang apa yang dipinjam
        $table->integer('quantity')->default(1);                              // Jumlah yang dipinjam
        $table->string('status')->default('keranjang');                       // Status: 'keranjang', 'pending', 'disetujui'
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cart');
    }
};
