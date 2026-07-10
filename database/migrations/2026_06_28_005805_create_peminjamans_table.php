<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('peminjamans', function (Blueprint $table) {
        $table->id();
        // Ini adalah relasi foreign key sesuai dengan gambar ERD di soal UAS kamu
        $table->foreignId('anggota_id')->constrained('anggotas')->onDelete('cascade');
        $table->foreignId('buku_id')->constrained('bukus')->onDelete('cascade');
        $table->date('tgl_pinjam');
        $table->date('tgl_kembali')->nullable(); // Ditulis nullable karena pas awal pinjam belum dibalikin
        $table->string('status')->default('Dipinjam'); // Otomatis berstatus dipinjam pas awal data masuk
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('peminjamans');
    }
};
