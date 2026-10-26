<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('penempatan');
            $table->string('jabatan');
            $table->string('nama')->nullable();
            $table->string('bagian')->nullable();
            $table->text('uraian')->nullable();
            $table->string('foto')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();

            $table->index(['penempatan', 'aktif', 'urutan']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('jabatans');
    }
};
