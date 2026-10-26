<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['publikasis', 'faqs', 'dokumens', 'halaman_biros', 'pengaturan_situses'] as $table) {
            Schema::table($table, function (Blueprint $table): void {
                $table->boolean('portal_kerjasama')->default(false)->index();
            });
        }
    }

    public function down(): void
    {
        foreach (['publikasis', 'faqs', 'dokumens', 'halaman_biros', 'pengaturan_situses'] as $table) {
            Schema::table($table, function (Blueprint $table): void {
                $table->dropIndex(['portal_kerjasama']);
                $table->dropColumn('portal_kerjasama');
            });
        }
    }
};
