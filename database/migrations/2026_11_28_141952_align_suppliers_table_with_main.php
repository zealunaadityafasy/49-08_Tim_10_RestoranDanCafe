<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('suppliers', function (Blueprint $table) {
            $table->renameColumn('alamat_toko', 'alamat');
            $table->renameColumn('no_kontak', 'no_telepon');
        });

        DB::statement("
            ALTER TABLE suppliers
            MODIFY nama_supplier VARCHAR(100) NOT NULL,
            MODIFY jenis_pasokan VARCHAR(50) NOT NULL,
            MODIFY alamat VARCHAR(255) NOT NULL,
            MODIFY no_telepon VARCHAR(20) NULL
        ");

        Schema::table('suppliers', function (Blueprint $table) {
            $table->dropColumn(['created_at', 'updated_at']);
        });
    }

    public function down(): void
    {
        // Tidak melakukan rollback otomatis agar data tetap aman.
    }
};