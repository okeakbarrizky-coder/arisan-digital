<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->increments('id_anggota');
            $table->string('username', 20)->unique();
            $table->string('password', 100);
            $table->enum('is_active', ['0', '1'])->default('1');
            $table->string('nama_lengkap', 50);
            $table->enum('gender', ['M', 'F']);
            $table->enum('role', ['pengurus', 'anggota'])->default('anggota');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggotas');
    }
};
