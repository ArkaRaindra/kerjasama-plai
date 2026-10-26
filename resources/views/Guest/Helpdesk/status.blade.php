@extends('Guest.Layout.portal')
@php $meta = $ref; @endphp

@section('konten')
    <section class="bg-white py-16 sm:py-20 dark:bg-[#001526]">
        <div class="mx-auto w-full max-w-[720px] px-5 sm:px-6">
            <p class="text-[12px] font-bold uppercase tracking-[0.14em] text-[#A82B1B]">Helpdesk Terpadu</p>
            <h1 class="mt-2 text-[34px] font-extrabold leading-tight tracking-[-0.03em] text-[#003049] dark:text-[#CEE5FF]">Cek Status Pengajuan</h1>
            <p class="mt-3 text-[15px] leading-7 text-[#6B7278] dark:text-[#94A3B8]">Masukkan kode pengajuan dan email yang dipakai saat mengajukan. OTP dikirim ke email itu untuk memastikan yang membuka status adalah pemohonnya. Sesi berlaku 30 menit, lalu verifikasi diulang.</p>

            @if ($langkah === 'identitas')
                <form method="POST" action="{{ route('helpdesk.status.kirim') }}" class="mt-8 rounded-[28px] bg-[#F7F8FA] p-5 sm:p-7 dark:bg-[#021D31]">
                    @csrf
                    @if (session('helpdesk_status_info'))
                        <div class="mb-4 rounded-xl bg-[#F4F7FB] px-4 py-3 text-sm text-[#003049] dark:bg-[#0A4666] dark:text-[#CEE5FF]">{{ session('helpdesk_status_info') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 rounded-xl bg-[#F8E7E4] px-4 py-3 text-sm text-[#A82B1B]">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <label class="block text-sm font-semibold text-[#003049] dark:text-[#CEE5FF]">Kode pengajuan
                        <input required name="kode" type="text" value="{{ old('kode') }}" placeholder="Kode pengajuan dari email konfirmasi" autocomplete="off" class="mt-1 w-full rounded-lg border border-[#E6EAEF] bg-white px-3 py-2.5 text-sm font-normal uppercase outline-none focus:border-[#ECA328] dark:border-[#1E3A52] dark:bg-[#001526]">
                    </label>
                    <label class="mt-4 block text-sm font-semibold text-[#003049] dark:text-[#CEE5FF]">Email yang digunakan saat mengajukan
                        <input required name="email" type="email" value="{{ old('email') }}" placeholder="nama@email.com" autocomplete="email" class="mt-1 w-full rounded-lg border border-[#E6EAEF] bg-white px-3 py-2.5 text-sm font-normal outline-none focus:border-[#ECA328] dark:border-[#1E3A52] dark:bg-[#001526]">
                    </label>
                    <button type="submit" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#A82B1B] px-5 py-3 text-sm font-bold text-white">
                        <x-portal.icon name="mail" class="text-[16px]" />
                        Kirim OTP
                    </button>
                </form>
            @elseif ($langkah === 'otp')
                <form method="POST" action="{{ route('helpdesk.status.cek') }}" class="mt-8 rounded-[28px] bg-[#F7F8FA] p-5 sm:p-7 dark:bg-[#021D31]">
                    @csrf
                    @if (session('helpdesk_otp_info'))
                        <div class="mb-4 rounded-xl bg-[#F4F7FB] px-4 py-3 text-sm text-[#003049] dark:bg-[#0A4666] dark:text-[#CEE5FF]">{{ session('helpdesk_otp_info') }}</div>
                    @endif
                    @if ($errors->any())
                        <div class="mb-4 rounded-xl bg-[#F8E7E4] px-4 py-3 text-sm text-[#A82B1B]">
                            <ul class="list-disc space-y-1 pl-4">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    <label class="block text-sm font-semibold text-[#003049] dark:text-[#CEE5FF]">Kode verifikasi (OTP)
                        <input required name="otp" type="text" inputmode="numeric" autocomplete="one-time-code" pattern="[0-9]{6}" maxlength="6" placeholder="6 angka" class="mt-1 w-full rounded-lg border border-[#E6EAEF] bg-white px-3 py-2.5 text-sm font-normal tracking-[0.3em] outline-none focus:border-[#ECA328] dark:border-[#1E3A52] dark:bg-[#001526]">
                    </label>
                    <button type="submit" class="mt-5 inline-flex items-center gap-2 rounded-lg bg-[#A82B1B] px-5 py-3 text-sm font-bold text-white">
                        Lihat status pengajuan
                    </button>
                </form>
                <div class="mt-4 flex flex-wrap items-center gap-4 text-sm">
                    <form method="POST" action="{{ route('helpdesk.status.ulang') }}">
                        @csrf
                        <button type="submit" class="font-bold text-[#003049] underline dark:text-[#FFBA40]">Kirim ulang OTP</button>
                    </form>
                    <a href="{{ route('helpdesk.status') }}" class="font-semibold text-[#6B7278] hover:text-[#A82B1B] dark:text-[#94A3B8]">Gunakan kode lain</a>
                </div>
            @else
                <article class="mt-8 rounded-[28px] bg-[#F7F8FA] p-5 sm:p-7 dark:bg-[#021D31]">
                    <div class="flex flex-wrap items-center justify-between gap-3">
                        <p class="text-sm text-[#6B7278] dark:text-[#94A3B8]">Kode pengajuan</p>
                        <span class="rounded-full px-3 py-1 text-xs font-bold {{ $laporan->statusTone() }}">{{ $laporan->statusLabel() }}</span>
                    </div>
                    <p class="mt-1 text-2xl font-extrabold tracking-wide text-[#003049] dark:text-[#CEE5FF]">{{ $laporan->kode }}</p>
                    <dl class="mt-6 space-y-4 text-sm">
                        <div>
                            <dt class="text-[#6B7278] dark:text-[#94A3B8]">Kategori</dt>
                            <dd class="font-semibold text-[#003049] dark:text-[#CEE5FF]">{{ $laporan->kategori }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#6B7278] dark:text-[#94A3B8]">Dikirim</dt>
                            <dd class="font-semibold text-[#003049] dark:text-[#CEE5FF]">{{ $laporan->created_at->timezone('Asia/Jakarta')->locale('id')->translatedFormat('d F Y, H:i') }} WIB</dd>
                        </div>
                        <div>
                            <dt class="text-[#6B7278] dark:text-[#94A3B8]">Pesan Anda</dt>
                            <dd class="mt-1 whitespace-pre-wrap font-medium leading-6 text-[#003049] dark:text-[#CEE5FF]">{{ $laporan->pesan }}</dd>
                        </div>
                        <div>
                            <dt class="text-[#6B7278] dark:text-[#94A3B8]">Tanggapan biro</dt>
                            <dd class="mt-1 whitespace-pre-wrap font-medium leading-6 text-[#003049] dark:text-[#CEE5FF]">{{ filled($laporan->tanggapan) ? $laporan->tanggapan : 'Belum ada tanggapan. Status akan diperbarui setelah pengajuan ditinjau.' }}</dd>
                        </div>
                    </dl>
                </article>
                <p class="mt-4 text-sm text-[#6B7278] dark:text-[#94A3B8]">Sesi ini berakhir dalam 30 menit. Setelah itu, kode pengajuan, email, dan OTP diminta lagi.</p>
            @endif

            <p class="mt-8 text-sm">
                <a href="{{ route('home') }}#helpdesk" class="font-bold text-[#003049] underline dark:text-[#FFBA40]">Kembali ke formulir helpdesk</a>
            </p>
        </div>
    </section>
@endsection
