<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    // database/migrations/xxxx_create_peminjaman_table.php
public function up()
{
    Schema::create('peminjaman', function (Blueprint $table) {
        $table->id();
        $table->foreignId('users_id')->constrained('users')->onDelete('cascade');
        $table->foreignId('buku_id')->constrained('buku')->onDelete('cascade');
        $table->date('tanggal_pinjam');
        $table->date('tanggal_kembali');
        $table->date('tanggal_dikembalikan')->nullable();
        $table->enum('status', ['dipinjam', 'dikembalikan'])->default('dipinjam');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjaman');
    }
};
