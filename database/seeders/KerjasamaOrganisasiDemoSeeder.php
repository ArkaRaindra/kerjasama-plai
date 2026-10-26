<?php

namespace Database\Seeders;

use App\Models\Jabatan;
use App\Models\Staf;
use App\Models\UnitKerja;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/** Optional preview data requested by the user. All personal names are fictional. */
class KerjasamaOrganisasiDemoSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $definitions = [
                'PIMPINAN' => ['Pimpinan Biro Bisnis dan Kerja Sama', 'Koordinasi arah kebijakan, pengembangan bisnis, dan kemitraan strategis.'],
                'KEMITRAAN' => ['Kemitraan & Hubungan Industri', 'Penjajakan mitra, program kolaborasi, serta pemantauan hubungan industri.'],
                'BISNIS' => ['Pengembangan Bisnis & Inovasi', 'Pengembangan layanan, hilirisasi riset, dan pendampingan inovasi.'],
                'LEGAL' => ['Legalitas & Administrasi Kerja Sama', 'Penelaahan dokumen, administrasi perjanjian, dan pengarsipan kerja sama.'],
                'SEKRETARIAT' => ['Sekretariat Biro Bisnis dan Kerja Sama', 'Informasi layanan, korespondensi, agenda, dan koordinasi kebutuhan mitra.'],
            ];
            $units = [];
            foreach ($definitions as $code => [$name, $description]) {
                $units[$code] = UnitKerja::firstOrCreate(['kode' => 'DEMO-KS-'.$code], [
                    'nama' => $name, 'deskripsi' => $description, 'urutan' => count($units), 'aktif' => true,
                ]);
            }

            $members = [
                ['KEPALA', 'PIMPINAN', 'Kepala Biro Bisnis dan Kerja Sama', 'Aditya Pratama', 'Memimpin strategi kemitraan dan pengembangan bisnis serta mengoordinasikan pelaksanaan program biro.', true],
                ['KOOR-KEMITRAAN', 'KEMITRAAN', 'Koordinator Kemitraan & Hubungan Industri', 'Nadia Rahmawati', 'Mengelola penjajakan mitra, menyelaraskan kebutuhan industri, dan memantau pelaksanaan kerja sama.', true],
                ['KOOR-BISNIS', 'BISNIS', 'Koordinator Pengembangan Bisnis & Inovasi', 'Rizky Mahendra', 'Mengembangkan peluang layanan, mendampingi hilirisasi riset, dan menghubungkan inovasi kampus dengan kebutuhan mitra.', true],
                ['KOOR-LEGAL', 'LEGAL', 'Koordinator Legalitas & Administrasi Kerja Sama', 'Dewi Anggraini', 'Mengoordinasikan penelaahan MoU dan PKS, kelengkapan administrasi, serta dokumentasi kesepakatan.', true],
                ['KOOR-SEKRETARIAT', 'SEKRETARIAT', 'Koordinator Sekretariat', 'Fajar Nugroho', 'Mengatur agenda biro, korespondensi, penerimaan pengajuan, dan komunikasi layanan kepada calon mitra.', true],
                ['STAF-KEMITRAAN', 'KEMITRAAN', 'Staf Program Kemitraan', 'Aulia Putri', 'Mendukung administrasi program magang, kuliah praktisi, dan kegiatan kolaborasi bersama mitra.', false],
                ['STAF-BISNIS', 'BISNIS', 'Staf Pengembangan Bisnis', 'Bagas Saputra', 'Menyiapkan informasi layanan, mendokumentasikan kebutuhan mitra, dan mendukung penyusunan usulan proyek.', false],
                ['STAF-ADMIN', 'LEGAL', 'Staf Administrasi & Dokumentasi', 'Intan Permatasari', 'Menata arsip perjanjian, mencatat tindak lanjut dokumen, dan menyiapkan laporan administrasi kerja sama.', false],
            ];

            foreach ($members as $order => [$code, $unit, $role, $name, $description, $showStructure]) {
                $position = Jabatan::firstOrCreate(['kode' => 'DEMO-KS-'.$code], [
                    'nama' => $role, 'unit_kerja_id' => $units[$unit]->id, 'uraian' => $description,
                    'urutan' => $order, 'aktif' => true, 'tampil_struktur' => $showStructure,
                ]);
                Staf::firstOrCreate(['kode' => 'DEMO-KS-PERSONEL-'.$code], [
                    'jabatan_id' => $position->id, 'nama' => $name, 'ringkasan' => $description,
                    'publikasikan_nama' => true, 'aktif' => true, 'urutan' => $order,
                ]);
            }
        });
    }
}
