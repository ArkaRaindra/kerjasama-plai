<?php

namespace Database\Seeders;

use App\Content\Kerjasama;
use App\Models\Dokumen;
use App\Models\Faq;
use App\Models\HalamanBiro;
use App\Models\PengaturanSitus;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class KerjasamaPortalSeeder extends Seeder
{
    public function run(): void
    {
        DB::transaction(function (): void {
            foreach (HalamanBiro::HALAMAN_KERJASAMA as $key => $label) {
                $page = Kerjasama::page(Str::after($key, 'kerjasama.'), false);
                HalamanBiro::firstOrCreate(['kunci' => $key], [
                    'portal_kerjasama' => true, 'judul' => $page['hero']['title'],
                    'deskripsi' => $page['summary'], 'bagian' => $page['blocks'],
                ]);
            }
            foreach (Kerjasama::defaultFaq() as $order => $faq) {
                Faq::firstOrCreate(['pertanyaan' => $faq['question']], [
                    'portal_kerjasama' => true, 'jawaban' => $faq['answer'], 'kategori' => 'Kemitraan',
                    'beranda' => $order < 4, 'terbit' => true, 'urutan' => $order,
                ]);
            }
            foreach (Kerjasama::defaultDocuments() as $order => $document) {
                Dokumen::firstOrCreate(['slug' => 'kerjasama-'.Str::slug($document['title'])], [
                    'portal_kerjasama' => true,
                    'jenis' => $document['format'] === 'PDF' ? Dokumen::PANDUAN : Dokumen::FORMULIR,
                    'judul' => $document['title'], 'kategori' => $document['category'],
                    'format' => $document['format'], 'urutan' => $order, 'terbit' => true,
                ]);
            }
            $contact = Kerjasama::defaultContact();
            PengaturanSitus::firstOrCreate(['portal_kerjasama' => true], [
                'email' => '', 'email_contoh' => false, 'alamat' => $contact['address'],
                'hari_layanan' => '', 'jam_buka' => '08:30', 'jam_tutup' => '16:30',
                'deskripsi_footer' => $contact['description'], 'label_rekrutmen' => '',
                'pengantar_rekrutmen' => '', 'jadwal_seleksi' => [],
            ]);
        });
    }
}
