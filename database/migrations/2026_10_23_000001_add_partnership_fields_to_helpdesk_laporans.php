<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('helpdesk_laporans', function (Blueprint $table) {
            $table->string('organisasi')->nullable();
            $table->string('telepon', 30)->nullable();
            $table->timestamp('persetujuan_pada')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('helpdesk_laporans', function (Blueprint $table) {
            $table->dropColumn(['organisasi', 'telepon', 'persetujuan_pada']);
        });
    }
};
