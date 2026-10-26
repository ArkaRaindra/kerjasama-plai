<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Str;

return new class extends Migration
{
    public function up(): void
    {
        // Keep the original records intact while transferring their data.
        Schema::rename('jabatans', 'jabatan_legacy');
        Schema::create('unit_kerjas', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 80)->unique();
            $table->string('nama')->unique();
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
        });
        Schema::create('jabatans', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 100)->unique();
            $table->string('nama');
            $table->foreignId('unit_kerja_id')->constrained('unit_kerjas')->restrictOnDelete();
            $table->text('uraian')->nullable();
            $table->unsignedInteger('urutan')->default(0);
            $table->boolean('tampil_struktur')->default(false);
            $table->boolean('aktif')->default(true);
            $table->timestamps();
            $table->unique(['unit_kerja_id', 'nama']);
        });
        Schema::create('stafs', function (Blueprint $table) {
            $table->id();
            $table->string('kode', 100)->unique();
            $table->string('nama')->nullable();
            $table->foreignId('jabatan_id')->constrained('jabatans')->restrictOnDelete();
            $table->string('foto')->nullable();
            $table->text('ringkasan')->nullable();
            $table->boolean('publikasikan_nama')->default(false);
            $table->boolean('aktif')->default(true);
            $table->unsignedInteger('urutan')->default(0);
            $table->timestamps();
        });

        $units = [
            'Pimpinan BOSDMU' => 'PIMPINAN', 'Organisasi & Tata Laksana' => 'ORTALA',
            'Sumber Daya Manusia' => 'SDM', 'TU, Rumah Tangga & Sarpras' => 'UMUM', 'Sekretariat BOSDMU' => 'SEKRETARIAT',
        ];
        $positions = [
            'Kepala Biro' => 'KEPALA-BIRO', 'Kepala Bagian Organisasi' => 'KABAG-ORTALA',
            'Kepala Bagian SDM' => 'KABAG-SDM', 'Kepala Bagian Umum' => 'KABAG-UMUM',
            'Staf Administrasi SDM' => 'STAF-SDM', 'Staf Organisasi & Dokumen' => 'STAF-ORTALA',
            'Koordinator Fasilitas' => 'KOOR-FASILITAS', 'Petugas Sekretariat' => 'PETUGAS-SEKRETARIAT',
        ];
        DB::transaction(function () use ($units, $positions): void {
            foreach (DB::table('jabatan_legacy')->orderBy('id')->get() as $old) {
                $unitName = trim($old->bagian ?? '') ?: 'Sekretariat Biro Bisnis dan Kerja Sama';
                $unit = DB::table('unit_kerjas')->where('nama', $unitName)->first();
                if (! $unit) {
                    $unitId = DB::table('unit_kerjas')->insertGetId([
                        'kode' => $units[$unitName] ?? 'UNIT-'.$old->id.'-'.Str::upper(Str::limit(Str::slug($unitName), 40, '')),
                        'nama' => $unitName, 'created_at' => now(), 'updated_at' => now(),
                    ]);
                } else {
                    $unitId = $unit->id;
                }
                $position = DB::table('jabatans')->where('unit_kerja_id', $unitId)->where('nama', $old->jabatan)->first();
                if (! $position) {
                    $code = $positions[$old->jabatan] ?? 'JAB-'.$old->id;
                    if (DB::table('jabatans')->where('kode', $code)->exists()) {
                        $code .= '-'.$old->id;
                    }
                    $positionId = DB::table('jabatans')->insertGetId([
                        'kode' => $code, 'nama' => $old->jabatan, 'unit_kerja_id' => $unitId, 'uraian' => $old->uraian,
                        'urutan' => $old->urutan, 'aktif' => $old->aktif,
                        'tampil_struktur' => $old->penempatan === 'struktur' && $old->aktif, 'created_at' => now(), 'updated_at' => now(),
                    ]);
                } else {
                    $positionId = $position->id;
                    if ($old->aktif) {
                        DB::table('jabatans')->where('id', $positionId)->update(['aktif' => true]);
                    }
                    if ($old->penempatan === 'struktur' && $old->aktif) {
                        DB::table('jabatans')->where('id', $positionId)->update(['tampil_struktur' => true]);
                    }
                }
                // A legacy structure row with a named holder must be retained too.
                if ($old->penempatan === 'pejabat' || (filled($old->nama) && $old->nama !== 'Nama belum dipublikasikan')) {
                    $code = 'STAF-'.DB::table('jabatans')->where('id', $positionId)->value('kode');
                    if (DB::table('stafs')->where('kode', $code)->exists()) {
                        $code .= '-'.$old->id;
                    }
                    DB::table('stafs')->insert([
                        'kode' => $code, 'nama' => $old->nama === 'Nama belum dipublikasikan' ? null : $old->nama, 'jabatan_id' => $positionId, 'foto' => $old->foto,
                        'ringkasan' => $old->uraian, 'urutan' => $old->urutan, 'aktif' => $old->aktif,
                        'publikasikan_nama' => false, 'created_at' => now(), 'updated_at' => now(),
                    ]);
                }
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('stafs');
        Schema::dropIfExists('jabatans');
        Schema::dropIfExists('unit_kerjas');
        Schema::rename('jabatan_legacy', 'jabatans');
    }
};
