<?php

namespace App\Content;

use App\Models\Jabatan;
use App\Models\Mitra;

/** Public partnership content adapted from the supplied design. */
final class Kerjasama
{
    public static function contact(): array
    {
        return KerjasamaCms::contact();
    }

    public static function faq(bool $home = false): array
    {
        return KerjasamaCms::faq($home);
    }

    public static function documents(): array
    {
        return KerjasamaCms::documents();
    }

    public static function partnerLogos(): array
    {
        return Mitra::query()->publik()
            ->whereNotNull('logo')
            ->orderBy('urutan')->orderBy('nama')
            ->get()
            ->map(fn (Mitra $mitra): ?array => $mitra->logoUrl() ? ['name' => $mitra->nama, 'image' => $mitra->logoUrl()] : null)
            ->filter()
            ->values()->all();
    }

    public static function defaultContact(): array
    {
        $email = config('kerjasama.emails.kerjasama');

        return [
            'logo' => asset('assets/images/logo/BMD-LOGO.webp'),
            'description' => 'Biro Bisnis dan Kerja Sama PLAI BMD menghubungkan keahlian kampus, riset terapan, dan kebutuhan industri untuk membangun kolaborasi yang berdampak.',
            'address' => 'Kampus PLAI BMD, Sleman, D.I. Yogyakarta.',
            'email' => $email,
            'email_humas' => config('kerjasama.emails.humas'),
            'phone' => null, 'days' => 'Jam layanan',
            'hours' => 'Menunggu publikasi sekretariat',
            'example' => filled($email) && str_ends_with((string) $email, '@example.ac.id'),
        ];
    }

    public static function pillars(): array
    {
        return [
            ['slug' => 'pendidikan-kurikulum', 'label' => 'Pendidikan & Kurikulum Bersama', 'icon' => 'book', 'summary' => 'Penyelarasan kurikulum vokasi AI bersama industri, kuliah praktisi, dan pembelajaran berbasis studi kasus.', 'audience' => 'Industri, asosiasi profesi, dan program studi.', 'requirements' => ['Profil organisasi dan bidang keahlian praktisi.', 'Peta kompetensi atau kebutuhan keterampilan industri.', 'Usulan topik, peserta, dan periode pembelajaran.'], 'outputs' => ['Peta kebutuhan kompetensi dan rekomendasi kurikulum.', 'Rencana kuliah praktisi atau proyek pembelajaran bersama.']],
            ['slug' => 'magang-studi-independen', 'label' => 'Program Magang & Studi Independen', 'icon' => 'briefcase', 'summary' => 'Pengalaman mahasiswa di industri melalui penempatan, proyek, dan pendampingan sesuai kebutuhan mitra.', 'audience' => 'Perusahaan, instansi, dan mahasiswa melalui program studi.', 'requirements' => ['Deskripsi posisi atau proyek, kuota, dan lokasi.', 'Kompetensi, durasi, serta skema pendampingan.', 'Identitas pembimbing industri dan rencana evaluasi.'], 'outputs' => ['Kesepakatan penempatan dan rencana pembelajaran.', 'Laporan kegiatan serta evaluasi kompetensi mahasiswa.']],
            ['slug' => 'riset-terapan', 'label' => 'Riset Terapan & Joint Research', 'icon' => 'flask', 'summary' => 'Penyelesaian masalah teknis melalui riset bersama, pengembangan model AI, dan pengujian berbasis kebutuhan mitra.', 'audience' => 'Tim riset, industri, pemerintah, dan lembaga pendanaan.', 'requirements' => ['Rumusan masalah, target capaian, dan konteks penggunaan.', 'Ketersediaan data, izin akses, dan batas kerahasiaan.', 'Usulan tim, pembiayaan, dan periode kegiatan.'], 'outputs' => ['Proposal serta rencana kerja riset bersama.', 'Laporan pengujian dan luaran sesuai kesepakatan HKI.']],
            ['slug' => 'prototipe-hilirisasi', 'label' => 'Pengembangan Prototipe & Hilirisasi', 'icon' => 'robot', 'summary' => 'Transformasi hasil riset menjadi prototipe yang dapat diuji, dikembangkan, dan dipersiapkan untuk kebutuhan industri.', 'audience' => 'Pemilik inovasi, pelaku usaha, dan mitra pengembangan produk.', 'requirements' => ['Deskripsi produk dan tingkat kesiapan teknologi.', 'Bukti kepemilikan atau hak pemanfaatan inovasi.', 'Skenario uji, kebutuhan pengguna, dan target pengembangan.'], 'outputs' => ['Purwarupa dan laporan validasi teknis.', 'Rencana pengembangan, lisensi, atau pemanfaatan produk.']],
            ['slug' => 'pelatihan-industri', 'label' => 'Pelatihan Industri & Rekualifikasi SDM', 'icon' => 'certificate', 'summary' => 'Peningkatan keterampilan tenaga kerja melalui pelatihan AI, pengolahan data, dan otomasi sesuai kebutuhan organisasi.', 'audience' => 'Perusahaan, komunitas profesi, dan instansi pemerintah.', 'requirements' => ['Profil peserta dan kebutuhan kompetensi.', 'Jumlah peserta, format pelaksanaan, dan jadwal usulan.', 'Kebutuhan perangkat, materi, serta metode evaluasi.'], 'outputs' => ['Rancangan modul dan penawaran program pelatihan.', 'Evaluasi pembelajaran; bentuk sertifikat disepakati per program.']],
            ['slug' => 'sponsorship-forum', 'label' => 'Sponsorship & Forum Diskusi Teknologi', 'icon' => 'messages', 'summary' => 'Dukungan acara, diskusi teknologi, dan pertemuan kampus dengan industri untuk memperluas jejaring kolaborasi.', 'audience' => 'Penyelenggara kegiatan, sponsor, komunitas, dan mitra industri.', 'requirements' => ['Proposal kegiatan, sasaran peserta, dan jadwal.', 'Bentuk dukungan dan manfaat bagi masing-masing pihak.', 'Rencana publikasi dan penanggung jawab kegiatan.'], 'outputs' => ['Kesepakatan dukungan atau pelaksanaan forum.', 'Dokumentasi kegiatan dan laporan pemanfaatan dukungan.']],
        ];
    }

    public static function services(): array
    {
        return [
            ['slug' => 'ai-readiness', 'label' => 'AI Readiness Assessment', 'icon' => 'chart-dots', 'summary' => 'Pemetaan kesiapan organisasi mengadopsi AI dari sisi proses, data, teknologi, dan sumber daya manusia.', 'audience' => 'Organisasi yang sedang merencanakan adopsi AI.', 'requirements' => ['Gambaran proses bisnis dan tujuan adopsi AI.', 'Inventaris data, infrastruktur, dan pemangku kepentingan.'], 'outputs' => ['Peta kesiapan dan prioritas peluang penerapan.', 'Rekomendasi tahapan adopsi sesuai hasil asesmen.']],
            ['slug' => 'sains-data', 'label' => 'Sains Data & Visualisasi Bisnis', 'icon' => 'database', 'summary' => 'Pengolahan data menjadi wawasan, visualisasi, serta dasbor untuk mendukung pengambilan keputusan.', 'audience' => 'Tim operasional, analis, dan pengambil keputusan.', 'requirements' => ['Pertanyaan bisnis dan indikator yang ingin dipantau.', 'Sampel data yang telah diizinkan untuk diproses.'], 'outputs' => ['Analisis dan rancangan visualisasi data.', 'Dasbor atau laporan sesuai lingkup kerja yang disepakati.']],
            ['slug' => 'audit-ai', 'label' => 'Audit & Keamanan Sistem AI', 'icon' => 'shield-check', 'summary' => 'Kajian keandalan, keamanan, dan tata kelola penggunaan sistem AI dengan lingkup pemeriksaan yang disepakati.', 'audience' => 'Pemilik atau pengelola sistem AI.', 'requirements' => ['Daftar sistem dan batas pemeriksaan yang diizinkan.', 'Dokumentasi arsitektur, akses uji, serta ketentuan kerahasiaan.'], 'outputs' => ['Laporan temuan dan prioritas perbaikan.', 'Rekomendasi penguatan tata kelola dan validasi lanjutan.']],
            ['slug' => 'ai-lab', 'label' => 'AI Computing Lab & Prototyping', 'icon' => 'cpu', 'summary' => 'Penjajakan kebutuhan eksperimen komputasi, pengujian model, dan pengembangan purwarupa bersama tim kampus.', 'audience' => 'Tim pengembang, peneliti, dan calon mitra industri.', 'requirements' => ['Deskripsi eksperimen dan kebutuhan komputasi.', 'Periode penggunaan, kebutuhan pendampingan, dan izin data.'], 'outputs' => ['Rencana eksperimen dan dukungan teknis.', 'Hasil pengujian atau purwarupa sesuai kesepakatan.']],
            ['slug' => 'inkubasi-startup', 'label' => 'Inkubasi Startup Teknologi Mahasiswa', 'icon' => 'rocket', 'summary' => 'Penjajakan pendampingan ide usaha teknologi, validasi kebutuhan pengguna, dan pengembangan model bisnis.', 'audience' => 'Tim mahasiswa dan calon mitra pendamping.', 'requirements' => ['Profil tim, ide produk, dan masalah pengguna.', 'Tahap pengembangan dan kebutuhan pendampingan.'], 'outputs' => ['Peta kebutuhan pendampingan.', 'Rencana validasi produk dan model bisnis.']],
        ];
    }

    /**
     * Sections removed from the public navigation. Definitions are kept so
     * existing CMS records (HalamanBiro) remain readable in the admin panel.
     */
    public const HIDDEN_SECTIONS = ['profil', 'pilar', 'layanan', 'dokumen'];

    public static function sections(): array
    {
        return array_values(array_filter(
            self::allSections(),
            fn (array $section): bool => ! in_array($section['key'], self::HIDDEN_SECTIONS, true),
        ));
    }

    public static function hiddenSections(): array
    {
        return array_values(array_filter(
            self::allSections(),
            fn (array $section): bool => in_array($section['key'], self::HIDDEN_SECTIONS, true),
        ));
    }

    private static function allSections(): array
    {
        $child = fn ($slug, $label, $summary) => compact('slug', 'label', 'summary');

        return [
            ['key' => 'profil', 'label' => 'Profil & Tata Kelola', 'summary' => 'Peran, nilai, dan tata kelola Biro Bisnis dan Kerja Sama PLAI BMD.', 'children' => [
                $child('tentang-biro', 'Tentang Biro', 'Penghubung kampus dengan kebutuhan mitra dan industri.'),
                $child('visi-misi', 'Visi & Misi', 'Arah pengembangan kolaborasi, inovasi, dan kemitraan berkelanjutan.'),
                $child('tugas-fungsi', 'Mandat & Tata Kelola', 'Pengelolaan kontrak, hilirisasi, dan hubungan mitra.'),
                $child('struktur-organisasi', 'Struktur Organisasi', 'Susunan jabatan, unit kerja, dan pembagian tanggung jawab biro.'),
                $child('pejabat-staf', 'Pejabat & Staf', 'Kenali pimpinan dan tim yang mendukung layanan bisnis serta kerja sama.'),
                $child('kontak', 'Kontak Sekretariat', 'Kanal penjajakan kerja sama dan informasi layanan.'),
            ]],
            ['key' => 'pilar', 'label' => 'Pilar Kolaborasi', 'summary' => 'Bentuk kerja sama jangka menengah dan panjang: pendidikan, magang, riset bersama, hilirisasi, pelatihan, serta forum industri.', 'children' => self::pillars()],
            ['key' => 'layanan', 'label' => 'Layanan Bisnis', 'summary' => 'Layanan keahlian untuk kebutuhan tertentu: asesmen AI, analisis data, audit sistem, eksperimen laboratorium, dan pendampingan startup. Ruang lingkup serta penawaran dibahas per kebutuhan.', 'children' => self::services()],
            ['key' => 'alur', 'label' => 'Alur Kemitraan', 'summary' => 'Tahapan awal dari eksplorasi kebutuhan hingga pelaksanaan dan evaluasi kerja sama.', 'children' => [
                $child('prosedur', 'Prosedur Kerja Sama', 'Lima tahap untuk memulai dan melaksanakan kolaborasi.'),
                $child('persyaratan', 'Persyaratan Calon Mitra', 'Informasi yang perlu disiapkan sebelum diskusi awal.'),
                $child('legalitas-hki', 'Legalitas, HKI & Kerahasiaan', 'Pokok kesepakatan untuk dibahas sebelum kegiatan berjalan.'),
                $child('pengajuan', 'Ajukan Kolaborasi', 'Sampaikan profil organisasi dan kebutuhan kolaborasi.'),
            ]],
            ['key' => 'project', 'label' => 'Project', 'summary' => 'Implementasi, tahapan, dan luaran kerja sama yang telah dipublikasikan.', 'children' => []],
            ['key' => 'mitra', 'label' => 'Mitra Kerja Sama', 'summary' => 'Direktori mitra dengan kerja sama resmi yang telah disetujui untuk publikasi.', 'children' => []],
            ['key' => 'dokumen', 'label' => 'Dokumen', 'summary' => 'Pusat panduan, format pengajuan, dan dokumen kerja sama.', 'children' => [
                $child('panduan', 'Panduan Kerja Sama', 'Rujukan alur serta persyaratan kemitraan.'),
                $child('formulir', 'Formulir & Format Proposal', 'Berkas untuk menyiapkan usulan kolaborasi.'),
                $child('mou-pks', 'Format MoU & PKS', 'Format perjanjian setelah tersedia dan disahkan.'),
            ]],
            ['key' => 'informasi', 'label' => 'Informasi', 'summary' => 'Agenda, pembaruan, dan jawaban untuk calon mitra.', 'children' => [
                $child('agenda', 'Agenda Kemitraan', 'Program terbuka dan kegiatan yang telah dikonfirmasi.'),
                $child('pengumuman', 'Berita & Pengumuman', 'Pembaruan kegiatan Biro Bisnis dan Kerja Sama.'),
                $child('faq', 'Pertanyaan Umum', 'Jawaban untuk mempersiapkan penjajakan kemitraan.'),
                $child('bantuan', 'Bantuan & Status Pengajuan', 'Hubungi biro atau pantau tindak lanjut pertanyaan.'),
            ]],
        ];
    }

    public static function steps(): array
    {
        return [
            ['title' => 'Eksplorasi Kebutuhan', 'text' => 'Calon mitra menyampaikan profil organisasi, tantangan, dan tujuan kolaborasi.'],
            ['title' => 'Diskusi Teknis', 'text' => 'Tim terkait membahas kebutuhan data, keahlian, kelayakan, serta batas pekerjaan.'],
            ['title' => 'Penyusunan TOR', 'text' => 'Para pihak merumuskan ruang lingkup, luaran, jadwal, sumber daya, dan pembiayaan.'],
            ['title' => 'Legalitas & MoU/PKS', 'text' => 'Kesepakatan ditelaah, termasuk HKI, kerahasiaan, hak, dan kewajiban para pihak.'],
            ['title' => 'Eksekusi & Evaluasi', 'text' => 'Pelaksanaan kegiatan dipantau dan hasilnya dievaluasi sesuai kesepakatan.'],
        ];
    }

    public static function defaultFaq(): array
    {
        return [
            ['question' => 'Bagaimana cara memulai kerja sama dengan PLAI BMD?', 'answer' => 'Isi formulir inisiasi dengan profil organisasi, bidang kerja sama, dan gambaran kebutuhan. Simpan kode pengajuan untuk memantau tindak lanjut melalui verifikasi email.'],
            ['question' => 'Apakah PLAI BMD menerima proyek prototipe dari skala UMKM?', 'answer' => 'UMKM dapat menyampaikan kebutuhan melalui formulir. Kelayakan, ketersediaan tim, dan lingkup pendampingan perlu dibahas terlebih dahulu. Pengiriman formulir belum merupakan persetujuan proyek.'],
            ['question' => 'Bagaimana pengelolaan Hak Kekayaan Intelektual (HKI) dalam riset bersama?', 'answer' => 'Kepemilikan hasil, hak pemanfaatan, publikasi, dan lisensi perlu disepakati dalam perjanjian sebelum kegiatan dimulai. Ketentuan tiap proyek mengikuti kesepakatan para pihak.'],
            ['question' => 'Siapa yang menjadi narahubung resmi untuk verifikasi kerja sama?', 'answer' => 'Gunakan formulir pada portal ini untuk menghubungi sekretariat. Nama PIC, email biro, nomor telepon, dan jam layanan akan ditampilkan setelah dikonfirmasi pengelola.'],
            ['question' => 'Berapa biaya dan lama proses pengajuan?', 'answer' => 'Biaya, durasi penelaahan, dan jadwal pelaksanaan belum dipublikasikan. Rincian dibahas berdasarkan kebutuhan dan dituangkan dalam kesepakatan; portal ini tidak menjanjikan waktu penyelesaian tertentu.'],
            ['question' => 'Apakah saya perlu mengunggah data perusahaan?', 'answer' => 'Untuk diskusi awal, cukup tuliskan ringkasan kebutuhan. Dokumen rahasia, data pribadi, dan akses sistem dibahas melalui kanal yang disepakati setelah penelaahan kebutuhan kerahasiaan.'],
        ];
    }

    public static function defaultDocuments(): array
    {
        return array_map(fn ($item) => ['title' => $item[0], 'category' => $item[1], 'format' => $item[2], 'edition' => 'Menunggu pengesahan', 'size' => null, 'url' => null], [
            ['Buku Panduan Kerja Sama PLAI BMD', 'Panduan', 'PDF'],
            ['Format Proposal Kolaborasi & Kerangka Acuan Kerja', 'Formulir', 'DOCX'],
            ['Format Nota Kesepahaman (MoU)', 'Perjanjian', 'DOCX'],
            ['Format Perjanjian Kerja Sama (PKS)', 'Perjanjian', 'DOCX'],
            ['Katalog Layanan Laboratorium & Riset Terapan', 'Katalog', 'PDF'],
        ]);
    }

    public static function values(): array
    {
        return [
            ['icon' => 'shield-check', 'title' => 'Profesionalisme', 'text' => 'Standar layanan dan kompetensi yang relevan dengan kebutuhan mitra.'],
            ['icon' => 'eye', 'title' => 'Transparansi', 'text' => 'Ruang lingkup, pembiayaan, dan tanggung jawab dibahas secara terbuka.'],
            ['icon' => 'infinity', 'title' => 'Kemitraan Berkelanjutan', 'text' => 'Hubungan jangka panjang yang memberi manfaat bagi para pihak.'],
            ['icon' => 'building-factory', 'title' => 'Relevansi Industri', 'text' => 'Kolaborasi berangkat dari persoalan dan kebutuhan nyata dunia kerja.'],
        ];
    }

    public static function mandates(): array
    {
        return [
            ['icon' => 'file-certificate', 'title' => 'Tata Kelola Legal & Kontrak', 'text' => 'Koordinasi penelaahan MoU, PKS, dan dokumen kerja sama; pembahasan hak, kewajiban, serta kepatuhan para pihak.'],
            ['icon' => 'bulb', 'title' => 'Hilirisasi Riset & Inovasi', 'text' => 'Menghubungkan hasil penelitian dengan kebutuhan pengembangan, pengujian, dan pemanfaatan teknologi bersama mitra.'],
            ['icon' => 'users', 'title' => 'Manajemen Hubungan Mitra', 'text' => 'Penjajakan peluang, koordinasi komunikasi, serta pemantauan dan evaluasi pelaksanaan kolaborasi.'],
        ];
    }

    public static function page(string $key, bool $managed = true): ?array
    {
        [$sectionKey, $slug] = array_pad(explode('.', $key, 2), 2, '');
        $section = collect(self::allSections())->firstWhere('key', $sectionKey);
        $child = collect($section['children'] ?? [])->firstWhere('slug', $slug);
        if (! $child) {
            return null;
        }

        $blocks = match ($key) {
            'profil.tentang-biro' => [self::prose('Penghubung Kampus dan Industri', [self::contact()['description']]), self::cards('Nilai Kerja Biro', self::values()), self::cards('Tiga Mandat Utama', self::mandates())],
            'profil.visi-misi' => [
                ['type' => 'quote', 'quote' => 'Menjadi penghubung strategis antara keahlian kampus dan kebutuhan industri melalui kolaborasi yang inovatif, berkelanjutan, dan berdampak bagi masyarakat.', 'attribution' => 'Visi Biro Bisnis dan Kerja Sama'],
                self::prose('Misi Biro Bisnis dan Kerja Sama', ['Mewujudkan sinergi pendidikan vokasi, riset terapan, dan kebutuhan mitra melalui langkah berikut.'], [
                    'Membangun kemitraan dengan industri, pemerintah, dan institusi pendidikan berdasarkan kebutuhan serta manfaat bersama.',
                    'Menyelaraskan pendidikan dan pengembangan talenta dengan kebutuhan dunia kerja melalui kurikulum bersama, magang, dan pelatihan.',
                    'Mendorong riset terapan, pengembangan prototipe, dan hilirisasi inovasi kecerdasan buatan untuk menjawab tantangan mitra.',
                    'Mengelola kerja sama secara profesional dan transparan, dengan kejelasan ruang lingkup, hak, kewajiban, serta evaluasi kegiatan.',
                    'Memperkuat jejaring kolaborasi berkelanjutan untuk menghasilkan solusi yang bernilai bagi industri dan masyarakat.',
                ]),
            ],
            'profil.tugas-fungsi' => [self::cards('Tata Kelola Kolaborasi', self::mandates()), self::prose('Prinsip Pelaksanaan', ['Setiap kolaborasi memiliki tujuan, penanggung jawab, ruang lingkup, dan luaran yang disepakati. Pembagian tanggung jawab dapat dilihat melalui halaman Struktur Organisasi dan Pejabat & Staf.'])],
            'profil.struktur-organisasi' => [[
                'type' => 'org-list', 'heading' => 'Susunan Jabatan & Unit Kerja',
                'intro' => 'Pembagian tanggung jawab dalam pengelolaan layanan Biro Bisnis dan Kerja Sama.',
                'members' => Jabatan::listed(Jabatan::STRUKTUR),
                'empty' => 'Susunan jabatan dan unit kerja akan ditampilkan setelah dipublikasikan oleh biro.',
                'linkLabel' => 'Ajukan Kolaborasi', 'linkUrl' => route('alur.pengajuan'),
            ]],
            'profil.pejabat-staf' => [[
                'type' => 'team', 'heading' => 'Pimpinan & Tim Biro',
                'intro' => 'Informasi jabatan, unit kerja, dan peran setiap anggota tim layanan.',
                'members' => Jabatan::listed(Jabatan::PEJABAT),
                'empty' => 'Profil pimpinan dan staf akan ditampilkan setelah dipublikasikan oleh biro. Untuk kebutuhan kerja sama, silakan hubungi sekretariat.',
                'linkLabel' => 'Ajukan Kolaborasi', 'linkUrl' => route('alur.pengajuan'),
            ]],
            'alur.prosedur' => [['type' => 'steps', 'heading' => 'Alur Kemitraan Terstruktur & Cepat', 'steps' => self::steps(), 'layout' => 'flow'], self::prose('Jadwal dan Biaya', ['Waktu penelaahan, biaya layanan, serta jadwal pelaksanaan dikonfirmasi berdasarkan lingkup kerja. Tahapan ini merupakan gambaran proses, bukan jaminan penerimaan usulan.'])],
            'alur.persyaratan' => [self::prose('Persiapan Diskusi Awal', ['Siapkan informasi berikut untuk membantu penelaahan kebutuhan. Kelengkapan lanjutan akan dikonfirmasi oleh sekretariat.'], ['Nama serta profil singkat organisasi.', 'Nama PIC, jabatan, email, dan nomor yang dapat dihubungi.', 'Bidang kolaborasi, rumusan masalah, serta target luaran.', 'Periode kegiatan dan gambaran sumber daya atau pembiayaan.', 'Kebutuhan kerahasiaan, penggunaan data, dan pengaturan HKI.'])],
            'alur.legalitas-hki' => [self::prose('Pokok Kesepakatan Sebelum Pelaksanaan', ['Bentuk dokumen dan ketentuannya dibahas oleh para pihak bersama pengelola yang berwenang. Format resmi MoU, PKS, dan NDA belum dipublikasikan.'], ['Identitas pihak, kewenangan penandatangan, dan masa berlaku.', 'Ruang lingkup, pembiayaan, luaran, serta mekanisme evaluasi.', 'Hak atas hasil riset, lisensi, dan persetujuan publikasi.', 'Kerahasiaan, akses data, dan pembatasan penggunaan informasi.', 'Perubahan, penghentian, dan penyelesaian perbedaan pendapat.'])],
            'informasi.faq' => [['type' => 'faq', 'heading' => 'Pertanyaan Umum Kemitraan', 'faq' => self::faq(), 'search' => true]],
            'proyek.studi-kasus' => [self::prose('Dampak Terukur Kolaborasi', ['Ruang kolaborasi mencakup deteksi kualitas produksi, prediksi permintaan dan rantai pasok, serta pelatihan AI untuk aparatur. Setiap kegiatan menghubungkan keahlian kampus dengan kebutuhan nyata mitra.'], ['Publikasi proyek akan memuat masalah awal, lingkup solusi, periode, dan pelaksana.', 'Hasil perlu dilengkapi metode pengukuran, bukti, dan persetujuan mitra.'])],
            'proyek.mitra' => [self::prose('Jejaring Kolaborasi', ['Jejaring kolaborasi mempertemukan industri, pelaku usaha, dan pemerintah untuk mendukung pendidikan vokasi, riset terapan, serta pengembangan inovasi.'], ['Direktori akan memuat nama, kategori, dan wilayah mitra.', 'Lingkup kegiatan, masa berlaku, dan status kerja sama perlu diverifikasi.'])],
            'informasi.agenda' => [self::prose('Program Terbuka Periode Ini', ['Belum ada agenda kemitraan yang dikonfirmasi. Jadwal, kuota, persyaratan, PIC, dan tautan pendaftaran akan ditampilkan setelah program disahkan.'])],
            'informasi.pengumuman' => [self::prose('Pembaruan Biro', ['Belum ada berita atau pengumuman kemitraan yang dipublikasikan. Berita akan dilengkapi tanggal, sumber, dokumentasi, dan tautan kegiatan terkait.'])],
            default => [],
        };

        if (in_array($sectionKey, ['pilar', 'layanan'], true)) {
            $blocks = [self::prose('Sasaran Kolaborasi', [$child['audience']]), self::prose('Informasi yang Disiapkan', [], $child['requirements']), self::prose('Luaran yang Dapat Dibahas', [], $child['outputs']), ['type' => 'steps', 'heading' => 'Tahapan Penjajakan', 'steps' => array_slice(self::steps(), 0, 3)]];
        }

        $content = ['summary' => $child['summary'], 'hero' => ['title' => $child['label'], 'description' => $child['summary'], 'icon' => $child['icon'] ?? 'heart-handshake'], 'blocks' => $blocks];

        return $managed ? KerjasamaCms::page($key, $content) : $content;
    }

    private static function cards(string $heading, array $items): array
    {
        return ['type' => 'cards', 'heading' => $heading, 'items' => $items];
    }

    private static function prose(string $heading, array $paragraphs, array $bullets = []): array
    {
        return ['type' => 'prose', 'heading' => $heading, 'paragraphs' => $paragraphs, 'bullets' => $bullets];
    }
}
