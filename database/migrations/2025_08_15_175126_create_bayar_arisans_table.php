<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bayar_arisan', function (Blueprint $table) {
            $table->increments('id_bayar');
            $table->unsignedInteger('arisan_id');
            $table->string('nama_lengkap', 100); // Kolom baru untuk nama pembayar
            $table->decimal('nominal_bayar', 10, 2);
            $table->timestamp('created_at')->useCurrent();
            
            $table->foreign('arisan_id')->references('id_arisan')->on('arisan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bayar_arisan');
    }
};