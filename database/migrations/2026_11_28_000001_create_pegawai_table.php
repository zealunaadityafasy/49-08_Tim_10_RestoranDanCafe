<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pegawai', function (Blueprint $table) {
            $table->increments('id_pegawai');

            $table->string('nama', 255);
            $table->string('posisi', 100);
            $table->string('jabatan_kerja', 100);
            $table->string('kontak', 30);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pegawai');
    }
};
