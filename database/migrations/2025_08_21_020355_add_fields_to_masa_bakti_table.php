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
        Schema::table('masa_bakti', function (Blueprint $table) {
            $table->unsignedBigInteger('hmp_id')->after('id');
            $table->year('tahun_mulai')->after('hmp_id');
            $table->year('tahun_selesai')->after('tahun_mulai');
            $table->enum('status', ['aktif', 'nonaktif'])->default('nonaktif')->after('tahun_selesai');

            $table->foreign('hmp_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('masa_bakti', function (Blueprint $table) {
            $table->dropForeign(['hmp_id']);
            $table->dropColumn(['hmp_id', 'tahun_mulai', 'tahun_selesai', 'status']);
        });
    }
};
