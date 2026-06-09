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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->text('description')->nullable();
        $table->integer('price');
        $table->integer('stock');
        
        // KOLOM BARU ALA STEAM:
        $table->string('genre')->nullable();         // Contoh: RPG, Action, Adventure
        $table->string('developer')->nullable();     // Nama Developer
        $table->string('publisher')->nullable();     // Nama Publisher
        $table->date('release_date')->nullable();    // Tanggal Rilis
        $table->string('review_status')->default('Sangat Positif'); // Sangat Positif, Positif, dll.
        $table->boolean('os_windows')->default(true); // Mendukung Windows?
        $table->boolean('os_mac')->default(false); 
        $table->string('image')->nullable();  // Mendukung Mac?
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
