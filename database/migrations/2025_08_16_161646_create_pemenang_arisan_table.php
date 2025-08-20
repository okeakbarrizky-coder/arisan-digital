<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePemenangArisanTable extends Migration
{
    public function up()
    {
        Schema::create('pemenang_arisan', function (Blueprint $table) {
            $table->id('id_pemenang');
            // PERBAIKAN: Ubah menjadi unsignedInteger untuk match dengan tipe increments()
            $table->unsignedInteger('arisan_id');
            $table->string('pemenang_1_nama', 100)->nullable();
            $table->decimal('pemenang_1_nominal', 15, 2)->nullable()->default(0);
            $table->string('pemenang_2_nama', 100)->nullable();
            $table->decimal('pemenang_2_nominal', 15, 2)->nullable()->default(0);
            $table->string('pemenang_3_nama', 100)->nullable();
            $table->decimal('pemenang_3_nominal', 15, 2)->nullable()->default(0);
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('arisan_id')
                  ->references('id_arisan')
                  ->on('arisan')
                  ->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('pemenang_arisan');
    }
}