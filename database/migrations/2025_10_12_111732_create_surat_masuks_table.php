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
        Schema::create('surat_masuk', function (Blueprint $table) {
            $table->id();
            $table->string('perihal');
            $table->string('tujuan_surat');
            $table->unsignedBigInteger('bidang_tujuan'); // user_id bidang tujuan
            $table->string('docx_filepath');
            $table->timestamp('waktu_diterima')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
    Schema::dropIfExists('surat_masuk');
    }
};
