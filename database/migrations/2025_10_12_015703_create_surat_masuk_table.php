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
    Schema::create('surat_masuk', function (Blueprint $table) {
        $table->id();
        $table->string('perihal');
        $table->string('tujuan_surat');
        $table->string('docx_filepath');
        $table->string('bidang_tujuan'); // This column links the letter to the target department
        $table->string('status')->default('Diterima'); // The status can be 'Diterima' (Received), 'Dibalas' (Replied), etc.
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
