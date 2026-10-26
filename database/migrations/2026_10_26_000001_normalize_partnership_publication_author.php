<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('publikasis', function (Blueprint $table): void {
            $table->string('penulis')->default('Biro Bisnis dan Kerja Sama')->change();
        });

        // Only replace the inherited default on partnership records.
        // Preserve authors entered by editors and records from the previous portal.
        DB::table('publikasis')
            ->where('portal_kerjasama', true)
            ->whereRaw('LOWER(TRIM(penulis)) = ?', ['bosdmu'])
            ->update(['penulis' => 'Biro Bisnis dan Kerja Sama']);
    }

    public function down(): void
    {
        // This label correction intentionally survives a code rollback.
        // The column and existing records remain compatible with the previous code.
    }
};
