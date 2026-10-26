<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dokumens', function (Blueprint $table) {
            $table->id();
            $table->string('jenis');
            $table->string('judul');
            $table->string('kategori')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('nomor')->nullable();
            $table->string('tanggal')->nullable();
            $table->string('format')->default('PDF');
            $table->string('berkas')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('terbit')->default(true);
            $table->timestamps();

            $table->index(['jenis', 'terbit', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dokumens');
    }
};
