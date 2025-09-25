<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('izins', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade');
        $table->enum('durasi', ['Sehari', 'Setengah Hari', 'Lebih dari Sehari']);
        $table->date('tanggal_mulai');
        $table->enum('jenis', ['Sakit', 'Keluarga', 'Kegiatan Sekolah', 'Lain-lain']);
        $table->text('keterangan')->nullable();
        $table->enum('status', ['Belum Disetujui', 'Disetujui'])->default('Belum Disetujui');
        $table->timestamps();
    });
}

};
