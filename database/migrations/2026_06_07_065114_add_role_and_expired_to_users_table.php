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
        Schema::table('users', function (Blueprint $table) {
        // Menambahkan role dengan pilihan 'admin' atau 'pembeli'. Default-nya 'pembeli'
        $table->string('role')->default('pembeli')->after('email');
        
        // Menambahkan tanggal expired untuk membatasi akses 1 minggu
        $table->timestamp('expired_at')->nullable()->after('role');
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
       Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['role', 'expired_at']);
    });
    }
};
