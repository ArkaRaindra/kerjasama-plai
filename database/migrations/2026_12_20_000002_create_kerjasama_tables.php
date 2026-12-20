<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('mitras', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->string('slug')->unique();
            $table->string('kategori')->nullable();
            $table->string('wilayah')->nullable();
            $table->text('alamat')->nullable();
            $table->text('deskripsi')->nullable();
            $table->string('logo')->nullable();
            $table->string('website')->nullable();
            $table->string('email')->nullable();
            $table->string('telepon', 50)->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('terbit')->default(false);
            $table->boolean('contoh')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
            $table->index(['terbit', 'contoh']);
        });

        Schema::create('kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('mitra_id')->constrained('mitras')->cascadeOnDelete();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('jenis')->default('pks');
            $table->string('nomor')->nullable();
            $table->string('bidang')->nullable();
            $table->string('status')->default('dalam_proses');
            $table->date('tanggal_mulai')->nullable();
            $table->date('tanggal_selesai')->nullable();
            $table->text('ringkasan')->nullable();
            $table->longText('deskripsi')->nullable();
            $table->string('lokasi')->nullable();
            $table->boolean('terbit')->default(false);
            $table->boolean('contoh')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
            $table->index(['terbit', 'contoh', 'status']);
        });

        Schema::create('tahapan_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kerjasama_id')->constrained('kerjasamas')->cascadeOnDelete();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->date('tanggal')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        Schema::create('luaran_kerjasamas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('kerjasama_id')->constrained('kerjasamas')->cascadeOnDelete();
            $table->string('judul');
            $table->string('jenis')->nullable();
            $table->text('deskripsi')->nullable();
            $table->date('tanggal')->nullable();
            $table->string('url')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('luaran_kerjasamas');
        Schema::dropIfExists('tahapan_kerjasamas');
        Schema::dropIfExists('kerjasamas');
        Schema::dropIfExists('mitras');
    }
};
