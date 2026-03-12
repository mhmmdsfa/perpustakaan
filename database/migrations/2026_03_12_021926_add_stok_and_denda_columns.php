<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Menambahkan kolom stok di tabel buku
        Schema::table('buku', function (Blueprint $table) {
            $table->integer('stok')->default(0)->after('tahun_terbit');
        });

        // Menambahkan kolom denda di tabel peminjaman
        Schema::table('peminjaman', function (Blueprint $table) {
            $table->integer('denda')->default(0)->after('status_peminjaman');
        });
    }

    public function down(): void
    {
        Schema::table('buku', function (Blueprint $table) {
            $table->dropColumn('stok');
        });

        Schema::table('peminjaman', function (Blueprint $table) {
            $table->dropColumn('denda');
        });
    }
};