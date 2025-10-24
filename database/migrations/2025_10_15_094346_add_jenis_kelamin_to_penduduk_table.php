<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            // Tambahkan hanya jika kolom belum ada
            if (!Schema::hasColumn('penduduk', 'jenis_kelamin')) {
                $table->string('jenis_kelamin', 20)->after('nik');
            }
        });
    }

    public function down(): void
    {
        Schema::table('penduduk', function (Blueprint $table) {
            // Hapus hanya jika kolomnya ada
            if (Schema::hasColumn('penduduk', 'jenis_kelamin')) {
                $table->dropColumn('jenis_kelamin');
            }
        });
    }
};
