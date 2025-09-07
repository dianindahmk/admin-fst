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
        Schema::table('anggaran_hmps', function (Blueprint $table) {
            $table->unsignedBigInteger('hmp_id')->nullable()->after('id');
            $table->unsignedBigInteger('masa_bakti_id')->nullable()->after('hmp_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('anggaran_hmps', function (Blueprint $table) {
            $table->dropColumn(['hmp_id', 'masa_bakti_id']);
        });
    }
};
