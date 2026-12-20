<?php

namespace Database\Seeders;

use App\Models\Kerjasama;
use App\Models\Mitra;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

/**
 * Example partner and cooperation records for operator previews. Every record is
 * flagged with contoh=true so it never appears on the public portal.
 */
class KerjasamaContohSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            $mitras = [
                [
                    'nama' => 'Contoh Mitra Industri Nusantara',
                    'slug' => 'contoh-mitra-industri-nusantara',
                    'kategori' => 'Industri',
                    'wilayah' => 'Sleman, D.I. Yogyakarta',
                    'alamat' => 'Alamat contoh untuk pratinjau pengelola.',
                    'deskripsi' => 'Data contoh mitra industri untuk pratinjau pengelola. Bukan data mitra resmi.',
                    'latitude' => -7.7828,
                    'longitude' => 110.3671,
                    'terbit' => false,
                    'contoh' => true,
                    'urutan' => 1,
                ],
                [
                    'nama' => 'Contoh Mitra Lembaga Pendidikan',
                    'slug' => 'contoh-mitra-lembaga-pendidikan',
                    'kategori' => 'Pendidikan',
                    'wilayah' => 'Kota Yogyakarta, D.I. Yogyakarta',
                    'alamat' => 'Alamat contoh untuk pratinjau pengelola.',
                    'deskripsi' => 'Data contoh mitra pendidikan untuk pratinjau pengelola. Bukan data mitra resmi.',
                    'latitude' => -7.7956,
                    'longitude' => 110.3695,
                    'terbit' => false,
                    'contoh' => true,
                    'urutan' => 2,
                ],
            ];

            foreach ($mitras as $data) {
                $mitra = Mitra::firstOrCreate(['slug' => $data['slug']], $data);

                $kerjasama = Kerjasama::firstOrCreate(
                    ['slug' => 'contoh-kerja-sama-'.$mitra->slug],
                    [
                        'mitra_id' => $mitra->id,
                        'judul' => 'Contoh Kolaborasi '.$mitra->nama,
                        'jenis' => 'pks',
                        'nomor' => 'CONTOH/001/'.$mitra->id,
                        'bidang' => 'Riset Terapan & Joint Research',
                        'status' => Kerjasama::STATUS_DALAM_PROSES,
                        'tanggal_mulai' => now()->startOfMonth()->toDateString(),
                        'tanggal_selesai' => now()->addYear()->startOfMonth()->toDateString(),
                        'ringkasan' => 'Ringkasan contoh kerja sama untuk pratinjau pengelola.',
                        'deskripsi' => "Data contoh ini hanya tampil di panel pengelola dan tidak dipublikasikan ke situs publik.\n\nGunakan sebagai gambaran pengisian tahapan serta luaran.",
                        'lokasi' => $mitra->wilayah,
                        'perkembangan' => 'Contoh catatan perkembangan hasil untuk pratinjau pengelola.',
                        'sudah_menghasilkan_produk' => false,
                        'terbit' => false,
                        'contoh' => true,
                        'urutan' => 1,
                    ],
                );

                $kerjasama->tahapans()->firstOrCreate(
                    ['judul' => 'Penjajakan kebutuhan'],
                    ['deskripsi' => 'Contoh tahapan awal penjajakan.', 'tanggal' => now()->toDateString(), 'urutan' => 1],
                );
                $kerjasama->tahapans()->firstOrCreate(
                    ['judul' => 'Penyusunan ruang lingkup'],
                    ['deskripsi' => 'Contoh tahapan penyusunan dokumen kerja sama.', 'tanggal' => null, 'urutan' => 2],
                );
                $kerjasama->luarans()->firstOrCreate(
                    ['judul' => 'Contoh laporan kegiatan'],
                    ['jenis' => 'Laporan', 'deskripsi' => 'Contoh luaran untuk pratinjau pengelola.', 'tanggal' => null, 'urutan' => 1],
                );
            }
        });
    }
}
