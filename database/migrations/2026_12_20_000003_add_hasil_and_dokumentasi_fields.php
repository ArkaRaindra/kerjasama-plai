<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('kerjasamas', function (Blueprint $table) {
            $table->text('perkembangan')->nullable()->after('deskripsi');
            $table->boolean('sudah_menghasilkan_produk')->default(false)->after('status');
        });

        Schema::table('luaran_kerjasamas', function (Blueprint $table) {
            $table->string('dokumentasi_url')->nullable()->after('url');
        });
    }

    public function down(): void
    {
        Schema::table('luaran_kerjasamas', function (Blueprint $table) {
            $table->dropColumn('dokumentasi_url');
        });

        Schema::table('kerjasamas', function (Blueprint $table) {
            $table->dropColumn(['perkembangan', 'sudah_menghasilkan_produk']);
        });
    }
};
