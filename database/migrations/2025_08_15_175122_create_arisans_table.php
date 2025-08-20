<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arisan', function (Blueprint $table) {
            $table->increments('id_arisan');
            $table->time('waktu_mulai');
            $table->time('waktu_selesai');
            $table->string('nama_agenda');
            $table->text('deskripsi')->nullable();
            $table->enum('status', ['aktif', 'selesai'])->default('aktif');
            $table->date('tanggal'); // Tambahkan ini
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arisan');
    }
};