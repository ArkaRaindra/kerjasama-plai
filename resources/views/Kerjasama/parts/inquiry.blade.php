<section id="helpdesk" class="home-section helpdesk-section ks-inquiry">
<div class="home-container mx-auto w-full max-w-[1280px] px-4 sm:px-6 lg:px-12 ks-inquiry-layout">
    <div class="helpdesk-card">
        <x-portal.section-heading label="Formulir inisiasi awal" title="Inisiasi Diskusi Kolaborasi" description="Sampaikan profil organisasi dan kebutuhan Anda. Pengajuan ini merupakan awal penjajakan kerja sama." size="compact" />
        <form method="POST" action="{{ route('kemitraan.store') }}" class="biro-form">
            @csrf
            @if (session('helpdesk_kode'))<div class="form-success" role="status"><strong>Pengajuan Anda sudah tercatat.</strong><p>Kode pengajuan: <strong>{{ session('helpdesk_kode') }}</strong>. Simpan kode untuk memantau tindak lanjut.</p><a href="{{ route('helpdesk.status') }}">Cek status pengajuan</a></div>@endif
            @if ($errors->any())<div class="form-errors" role="alert"><strong>Periksa kembali isian Anda.</strong><ul>@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif
            <div class="form-two-columns">
                @foreach ([['nama', 'Nama Lengkap & Jabatan', 'text', 'name', 'Nama PIC dan jabatan'], ['organisasi', 'Organisasi / Perusahaan / Lembaga', 'text', 'organization', 'Nama organisasi'], ['email', 'Email Kerja Resmi', 'email', 'email', 'nama@organisasi.id'], ['telepon', 'Nomor Narahubung', 'tel', 'tel', '+62 ...']] as [$name, $label, $type, $autocomplete, $placeholder])
                <div><label for="mitra-{{ $name }}">{{ $label }} <span>*</span></label><input id="mitra-{{ $name }}" name="{{ $name }}" type="{{ $type }}" autocomplete="{{ $autocomplete }}" maxlength="{{ $name === 'telepon' ? 30 : 255 }}" value="{{ old($name) }}" placeholder="{{ $placeholder }}" required @error($name) aria-invalid="true" aria-describedby="error-{{ $name }}" @enderror>@error($name)<p id="error-{{ $name }}" class="field-error">{{ $message }}</p>@enderror</div>
                @endforeach
            </div>
            <div><label for="mitra-kategori">Bidang Kolaborasi yang Diminati <span>*</span></label><select id="mitra-kategori" name="kategori" required @error('kategori') aria-invalid="true" aria-describedby="error-kategori" @enderror><option value="">Pilih bidang kolaborasi...</option>@foreach (\App\Models\HelpdeskLaporan::KATEGORI_KEMITRAAN as $category)<option value="{{ $category }}" @selected(old('kategori') === $category)>{{ $category }}</option>@endforeach</select>@error('kategori')<p id="error-kategori" class="field-error">{{ $message }}</p>@enderror</div>
            <div id="mitra-kategori-lainnya-wrap" @if (old('kategori') !== \App\Models\HelpdeskLaporan::KATEGORI_LAINNYA) hidden @endif><label for="mitra-kategori-lainnya">Sebutkan Bidang Kolaborasi Lainnya <span>*</span></label><input id="mitra-kategori-lainnya" name="kategori_lainnya" type="text" maxlength="255" value="{{ old('kategori_lainnya') }}" placeholder="Tuliskan bidang kolaborasi yang Anda maksud" @if (old('kategori') === \App\Models\HelpdeskLaporan::KATEGORI_LAINNYA) required @endif @error('kategori_lainnya') aria-invalid="true" aria-describedby="error-kategori_lainnya" @enderror>@error('kategori_lainnya')<p id="error-kategori_lainnya" class="field-error">{{ $message }}</p>@enderror</div>
            <div><label for="mitra-pesan">Gambaran Kebutuhan atau Tantangan Organisasi <span>*</span></label><textarea id="mitra-pesan" name="pesan" rows="5" maxlength="5000" required placeholder="Jelaskan kebutuhan, target luaran, dan rencana waktu kolaborasi..." @error('pesan') aria-invalid="true" aria-describedby="error-pesan" @enderror>{{ old('pesan') }}</textarea>@error('pesan')<p id="error-pesan" class="field-error">{{ $message }}</p>@enderror</div>
            <div><label class="ks-consent" for="mitra-persetujuan"><input id="mitra-persetujuan" type="checkbox" name="persetujuan" value="1" required @checked(old('persetujuan')) @error('persetujuan') aria-invalid="true" aria-describedby="error-persetujuan" @enderror><span>Saya menyetujui data ini digunakan oleh Biro Bisnis dan Kerja Sama untuk menelaah dan menindaklanjuti pengajuan ini.</span></label>@error('persetujuan')<p id="error-persetujuan" class="field-error">{{ $message }}</p>@enderror</div>
            <div class="form-footer"><a href="{{ route('helpdesk.status') }}">Cek status pengajuan</a><button class="biro-button biro-button-navy" type="submit"><x-portal.icon name="send" /> Kirim Pengajuan Minat Kemitraan</button></div>
        </form>
    </div>
    <aside class="ks-contact-sidebar" aria-label="Informasi sekretariat dan lokasi kampus">
        @php $contact = \App\Content\Kerjasama::contact(); @endphp
        <div class="helpdesk-card">
            <x-portal.section-heading title="Sekretariat Biro Bisnis" description="Hubungi sekretariat untuk menjajaki kebutuhan kerja sama dan mengatur pertemuan dengan tim terkait." size="compact" />
            <dl class="ks-contact-details">
                <div>
                    <dt><x-portal.icon name="map-pin" />Lokasi Sekretariat</dt><dd>{{ $contact['address'] }}</dd>
                </div>
                <div>
                    <dt><x-portal.icon name="mail" />Email Biro Kerja Sama</dt><dd>@if ($contact['email'])<a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a>@if ($contact['example']) <span class="text-[12px] opacity-70">(contoh)</span>@endif @else Belum dipublikasikan. Silakan gunakan formulir di halaman ini. @endif</dd>
                </div>
                <div>
                    <dt><x-portal.icon name="mail" />Email Humas</dt><dd>@if ($contact['email_humas'])<a href="mailto:{{ $contact['email_humas'] }}">{{ $contact['email_humas'] }}</a> @else Belum dipublikasikan. @endif</dd>
                </div>
                <div>
                    <dt><x-portal.icon name="phone" />Telepon Narahubung</dt><dd>@if ($contact['phone'])<a href="tel:{{ preg_replace('/[^+0-9]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a>@else Belum dipublikasikan. @endif</dd>
                </div>
                <div>
                    <dt><x-portal.icon name="clock" />Jam Layanan Kemitraan</dt><dd>{{ $contact['hours'] }}</dd>
                </div>
            </dl>
        </div>
        <div class="helpdesk-card ks-contact-map">
            <iframe title="Peta lokasi kampus Politeknik Artificial Intelligence Budi Mulia Dua"
                src="https://www.google.com/maps?q=Politeknik+Artificial+Intelligence+Budi+Mulia+Dua&amp;output=embed"
                loading="lazy" referrerpolicy="no-referrer-when-downgrade" allowfullscreen></iframe>
            <div class="ks-map-caption">
                <span><x-portal.icon name="map-pin" /> Kampus PLAI BMD Yogyakarta</span>
                <a href="https://www.google.com/maps/search/?api=1&amp;query=Politeknik+Artificial+Intelligence+Budi+Mulia+Dua" target="_blank" rel="noopener noreferrer">Buka di Google Maps <x-portal.icon name="external-link" /></a>
            </div>
        </div>
    </aside>
</div>
</section>
<script>
document.addEventListener('DOMContentLoaded', function () {
    var kategori = document.getElementById('mitra-kategori');
    var lainnyaWrap = document.getElementById('mitra-kategori-lainnya-wrap');
    var lainnya = document.getElementById('mitra-kategori-lainnya');
    function syncKategoriLainnya() {
        if (!kategori || !lainnyaWrap || !lainnya) return;
        var show = kategori.value === @json(\App\Models\HelpdeskLaporan::KATEGORI_LAINNYA);
        lainnyaWrap.hidden = !show;
        lainnya.required = show;
        if (!show) lainnya.value = '';
    }
    if (kategori) {
        kategori.addEventListener('change', syncKategoriLainnya);
        syncKategoriLainnya();
    }
    @if ($errors->any() || session('helpdesk_kode'))
    var form = document.getElementById('helpdesk');
    form.scrollIntoView({block: 'start'});
    var field = form.querySelector('[aria-invalid="true"]');
    if (field) field.focus({preventScroll: true});
    @endif
});
</script>
