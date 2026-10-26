<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('publikasis', function (Blueprint $table) {
            $table->id();
            $table->string('jenis')->default('pengumuman');
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kategori')->nullable();
            $table->text('ringkasan')->nullable();
            $table->longText('isi');
            $table->string('penulis')->default('Biro Bisnis dan Kerja Sama');
            $table->date('tanggal');
            $table->dateTime('mulai')->nullable();
            $table->dateTime('selesai')->nullable();
            $table->string('peserta')->nullable();
            $table->string('koordinator')->nullable();
            $table->boolean('contoh')->default(false);
            $table->boolean('terbit')->default(false);
            $table->timestamps();
            $table->index(['terbit', 'tanggal', 'jenis']);
        });
        Schema::create('formasis', function (Blueprint $table) {
            $table->id();
            $table->string('judul');
            $table->string('slug')->unique();
            $table->string('kode')->unique();
            $table->string('kategori');
            $table->text('uraian');
            $table->text('persyaratan');
            $table->date('batas_pendaftaran');
            $table->boolean('contoh')->default(false);
            $table->boolean('terbit')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
        Schema::create('faqs', function (Blueprint $table) {
            $table->id();
            $table->string('kategori')->nullable();
            $table->string('pertanyaan')->unique();
            $table->text('jawaban');
            $table->boolean('beranda')->default(false);
            $table->boolean('terbit')->default(false);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });
        Schema::create('halaman_biros', function (Blueprint $table) {
            $table->id();
            $table->string('kunci')->unique();
            $table->string('judul');
            $table->text('deskripsi')->nullable();
            $table->text('pengantar')->nullable();
            $table->json('bagian')->nullable();
            $table->timestamps();
        });
        Schema::create('pengaturan_situses', function (Blueprint $table) {
            $table->id();
            $table->string('email');
            $table->boolean('email_contoh')->default(true);
            $table->string('telepon')->nullable();
            $table->text('alamat');
            $table->string('hari_layanan')->default('Senin–Jumat');
            $table->time('jam_buka')->default('08:30');
            $table->time('jam_tutup')->default('16:30');
            $table->string('logo')->nullable();
            $table->text('deskripsi_footer');
            $table->string('label_rekrutmen');
            $table->text('pengantar_rekrutmen');
            $table->json('jadwal_seleksi')->nullable();
            $table->timestamps();
        });
        Schema::table('dokumens', function (Blueprint $table) {
            $table->string('slug')->nullable()->unique();
            $table->boolean('portal_bosdmu')->default(false)->index();
        });
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_admin')->default(false);
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn('is_admin'));
        Schema::table('dokumens', function (Blueprint $table) {
            $table->dropUnique(['slug']);
            $table->dropIndex(['portal_bosdmu']);
            $table->dropColumn(['slug', 'portal_bosdmu']);
        });
        foreach (['pengaturan_situses', 'halaman_biros', 'faqs', 'formasis', 'publikasis'] as $table) {
            Schema::dropIfExists($table);
        }
    }
};
