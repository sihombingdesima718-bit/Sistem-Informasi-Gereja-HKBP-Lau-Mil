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
    Schema::create('berkas', function (Blueprint $table) {
        $table->id('id_berkas');
        $table->unsignedBigInteger('id_jemaat')->nullable();
        $table->string('jenis_berkas');
        $table->string('file');
        $table->date('tanggal');
        $table->text('keterangan')->nullable();

        $table->foreign('id_jemaat')
              ->references('id_jemaat')
              ->on('jemaat')
              ->onDelete('cascade');
    });
    }
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('berkas');
    }
};
