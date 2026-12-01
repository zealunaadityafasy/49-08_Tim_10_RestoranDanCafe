
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('reservasi', function (Blueprint $table) {
            $table->increments('id_reservasi');
            $table->integer('id_meja')->index();
            $table->string('nama_pelanggan', 100);
            $table->string('no_telepon', 20);
            $table->date('tanggal');
            $table->time('jam_mulai');
            $table->time('jam_selesai');
            $table->integer('jumlah_orang');
            $table->string('status', 20)->default('aktif');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reservasi');
    }
};
