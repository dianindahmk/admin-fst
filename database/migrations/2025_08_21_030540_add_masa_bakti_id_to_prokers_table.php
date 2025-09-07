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
        Schema::table('prokers', function (Blueprint $table) {
            $table->unsignedBigInteger('masa_bakti_id')->nullable()->after('user_id');
            $table->foreign('masa_bakti_id')->references('id')->on('masa_bakti')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prokers', function (Blueprint $table) {
            $table->dropForeign(['masa_bakti_id']);
            $table->dropColumn('masa_bakti_id');
        });
    }
};
