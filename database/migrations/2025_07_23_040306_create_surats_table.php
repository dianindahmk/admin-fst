<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    
    public function up()
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('jenis_surat');
            $table->json('data_pengajuan');
            $table->string('foto')->nullable(); 
            $table->enum('status', ['draf', 'diajukan', 'divalidasi_prodi', 'ditolak', 'diterbitkan'])->default('draf');
            $table->string('nomor_surat')->nullable(); 
            $table->string('file_pdf')->nullable(); 
            $table->date('tanggal_ajuan')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
