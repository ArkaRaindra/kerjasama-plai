<div class="ks-grid ks-grid-three">
    @foreach ([['scan', 'Otomasi Deteksi Kualitas Produksi Berbasis Computer Vision', 'Pemeriksaan visual produk dan pengujian model deteksi kualitas.'], ['chart-line', 'Sistem Prediksi Permintaan & Optimasi Rantai Pasok', 'Analisis pola permintaan untuk mendukung perencanaan operasional.'], ['school', 'Pelatihan AI Literasi & Peningkatan SDM Aparatur Daerah', 'Peningkatan pemahaman AI dan penerapannya dalam pekerjaan.']] as $project)
    <x-portal.info-card :icon="$project[0]" :title="$project[1]" :text="$project[2]" eyebrow="Kolaborasi terapan" tone="navy" />
    @endforeach
</div>
