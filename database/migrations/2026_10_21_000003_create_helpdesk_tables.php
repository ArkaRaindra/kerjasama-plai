<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('helpdesk_laporans', function (Blueprint $table) {
            $table->id();
            $table->string('kode')->unique();
            $table->string('nama');
            $table->string('email');
            $table->string('kategori');
            $table->string('nim')->nullable();
            $table->text('pesan');
            $table->string('status')->default('baru');
            $table->text('tanggapan')->nullable();
            $table->text('catatan_internal')->nullable();
            $table->timestamps();

            $table->index(['email', 'status']);
        });

        Schema::create('helpdesk_otps', function (Blueprint $table) {
            $table->id();
            $table->foreignId('helpdesk_laporan_id')->constrained()->cascadeOnDelete();
            $table->string('kode_hash');
            $table->timestamp('expires_at');
            $table->unsignedTinyInteger('attempts')->default(0);
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('helpdesk_otps');
        Schema::dropIfExists('helpdesk_laporans');
    }
};
