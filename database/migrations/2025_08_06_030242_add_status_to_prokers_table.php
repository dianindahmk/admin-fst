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
            if (!Schema::hasColumn('prokers', 'status')) {
                $table->string('status')->default('draf');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('prokers', function (Blueprint $table) {
            if (Schema::hasColumn('prokers', 'status')) {
                $table->dropColumn('status');
            }
        });
    }
};
