
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meja', function (Blueprint $table) {
            $table->increments('id_meja');
            $table->integer('nomor_meja')->unique();
            $table->integer('id_area')->index();
            $table->integer('kapasitas');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meja');
    }
};
