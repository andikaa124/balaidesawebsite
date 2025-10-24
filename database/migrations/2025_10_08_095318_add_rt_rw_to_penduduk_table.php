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
    Schema::table('penduduk', function (Blueprint $table) {
        $table->foreignId('rt_id')->nullable()->constrained('rt')->cascadeOnDelete();
        $table->foreignId('rw_id')->nullable()->constrained('rw')->cascadeOnDelete();
    });
}

public function down(): void
{
    Schema::table('penduduk', function (Blueprint $table) {
        $table->dropConstrainedForeignId('rt_id');
        $table->dropConstrainedForeignId('rw_id');
    });
}

};
