<?php

namespace App\Http\Controllers\Guest\Helpdesk;

use App\Http\Controllers\Controller;
use App\Mail\HelpdeskLaporanDiterima;
use App\Models\HelpdeskLaporan;
use App\Services\HelpdeskOtpService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\View\View;
use Throwable;

class HelpdeskController extends Controller
{
    public const OTP_INFO = 'Jika kode pengajuan dan email cocok, kode verifikasi sudah dikirim ke email tersebut. Periksa kotak masuk dan folder spam.';

    public const OTP_SALAH = 'Kode verifikasi tidak valid atau sudah kedaluwarsa.';

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255'],
            'kategori' => ['required', 'in:'.implode(',', HelpdeskLaporan::KATEGORI_KEMITRAAN)],
            'kategori_lainnya' => ['nullable', 'string', 'max:255', 'required_if:kategori,'.HelpdeskLaporan::KATEGORI_LAINNYA],
            'organisasi' => ['required', 'string', 'max:255'],
            'telepon' => ['required', 'string', 'max:30', 'regex:/^[+0-9() .-]{6,30}$/'],
            'persetujuan' => ['accepted'],
            'pesan' => ['required', 'string', 'max:5000'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan email yang valid.',
            'kategori.required' => 'Pilih kategori kebutuhan.',
            'kategori.in' => 'Kategori tidak dikenali.',
            'kategori_lainnya.required_if' => 'Tuliskan bidang kolaborasi lainnya bila memilih Lain-lain.',
            'kategori_lainnya.max' => 'Bidang kolaborasi lainnya maksimal 255 karakter.',
            'pesan.required' => 'Pesan wajib diisi.',
            'organisasi.required' => 'Nama organisasi wajib diisi.',
            'telepon.required' => 'Nomor narahubung wajib diisi.',
            'telepon.regex' => 'Masukkan nomor telepon yang valid.',
            'persetujuan.accepted' => 'Persetujuan penggunaan data diperlukan untuk menindaklanjuti pengajuan.',
        ]);

        $batas = 'helpdesk-submit:'.$request->ip();

        if (RateLimiter::tooManyAttempts($batas, 5)) {
            return back()
                ->withInput()
                ->withErrors(['email' => 'Terlalu banyak pengajuan. Coba lagi dalam satu jam.'])
                ->withFragment('helpdesk');
        }

        $laporan = HelpdeskLaporan::query()->create([
            'kode' => HelpdeskLaporan::buatKode(),
            'nama' => $data['nama'],
            'email' => $data['email'],
            'kategori' => $data['kategori'],
            'kategori_lainnya' => $data['kategori'] === HelpdeskLaporan::KATEGORI_LAINNYA
                ? ($data['kategori_lainnya'] ?? null)
                : null,
            'pesan' => $data['pesan'],
            'status' => HelpdeskLaporan::BARU,
            'organisasi' => $data['organisasi'],
            'telepon' => $data['telepon'],
            'persetujuan_pada' => now(),
        ]);

        RateLimiter::hit($batas, 3600);

        try {
            Mail::to($laporan->email)->send(new HelpdeskLaporanDiterima($laporan));
        } catch (Throwable $e) {
            report($e);
        }

        return redirect()
            ->route('home')
            ->withFragment('helpdesk')
            ->with('helpdesk_kode', $laporan->kode);
    }

    public function status(): View
    {
        return $this->halaman('identitas');
    }

    public function kirimOtp(Request $request, HelpdeskOtpService $otp): RedirectResponse
    {
        $data = $request->validate([
            'kode' => ['required', 'string', 'max:32'],
            'email' => ['required', 'email', 'max:255'],
        ], [
            'kode.required' => 'Kode pengajuan wajib diisi.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Masukkan email yang valid.',
        ]);

        $batasIp = 'helpdesk-cek:'.$request->ip();

        if (RateLimiter::tooManyAttempts($batasIp, 10)) {
            return back()
                ->withInput()
                ->withErrors(['kode' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }

        RateLimiter::hit($batasIp, 15 * 60);

        $laporan = HelpdeskLaporan::cari($data['kode'], $data['email']);

        if ($laporan) {
            $this->kirimJikaBoleh($laporan, $otp);
            session(['helpdesk.pending' => ['id' => $laporan->id]]);
        } else {
            Hash::make('000000');
            session(['helpdesk.pending' => ['id' => null]]);
        }

        return redirect()
            ->route('helpdesk.status.verifikasi')
            ->with('helpdesk_otp_info', self::OTP_INFO);
    }

    public function verifikasi(): View|RedirectResponse
    {
        if (! session()->has('helpdesk.pending')) {
            return redirect()->route('helpdesk.status');
        }

        return $this->halaman('otp');
    }

    public function cekOtp(Request $request, HelpdeskOtpService $otp): RedirectResponse
    {
        $data = $request->validate([
            'otp' => ['required', 'digits:6'],
        ], [
            'otp.required' => 'Masukkan kode verifikasi.',
            'otp.digits' => 'Kode verifikasi terdiri dari 6 angka.',
        ]);

        $batasIp = 'helpdesk-otp-cek:'.$request->ip();

        if (RateLimiter::tooManyAttempts($batasIp, 20)) {
            return back()->withErrors(['otp' => 'Terlalu banyak percobaan. Silakan coba lagi nanti.']);
        }

        RateLimiter::hit($batasIp, 10 * 60);

        $laporan = $this->laporanPending();
        $berhasil = $laporan && $otp->verifikasi($laporan, $data['otp']);

        if (! $berhasil) {
            return back()->withErrors(['otp' => self::OTP_SALAH]);
        }

        session()->forget('helpdesk.pending');
        session([
            'helpdesk.access' => [
                'id' => $laporan->id,
                'until' => now()->addMinutes(30)->getTimestamp(),
            ],
        ]);

        return redirect()->route('helpdesk.status.laporan');
    }

    public function kirimUlang(HelpdeskOtpService $otp): RedirectResponse
    {
        if (! session()->has('helpdesk.pending')) {
            return redirect()->route('helpdesk.status');
        }

        $laporan = $this->laporanPending();

        if ($laporan) {
            $this->kirimJikaBoleh($laporan, $otp);
        }

        return back()->with('helpdesk_otp_info', self::OTP_INFO);
    }

    public function laporan(): View|RedirectResponse
    {
        $akses = session('helpdesk.access');
        $sampai = is_array($akses) ? (int) ($akses['until'] ?? 0) : 0;
        $id = is_array($akses) ? ($akses['id'] ?? null) : null;

        if ($sampai < now()->getTimestamp() || ! $id) {
            session()->forget('helpdesk.access');

            return redirect()
                ->route('helpdesk.status')
                ->with('helpdesk_status_info', 'Sesi pengecekan berakhir. Masukkan kembali kode pengajuan dan email untuk mendapatkan OTP baru.');
        }

        $laporan = HelpdeskLaporan::query()->find($id);

        if (! $laporan) {
            session()->forget('helpdesk.access');

            return redirect()->route('helpdesk.status');
        }

        return $this->halaman('laporan', ['laporan' => $laporan]);
    }

    private function kirimJikaBoleh(HelpdeskLaporan $laporan, HelpdeskOtpService $otp): void
    {
        $batasEmail = 'helpdesk-otp:'.$laporan->email;

        if (RateLimiter::tooManyAttempts($batasEmail, 5) || ! $otp->bolehKirim($laporan)) {
            return;
        }

        $otp->kirim($laporan);
        RateLimiter::hit($batasEmail, 3600);
    }

    private function laporanPending(): ?HelpdeskLaporan
    {
        $pending = session('helpdesk.pending');
        $id = is_array($pending) ? ($pending['id'] ?? null) : null;

        return $id ? HelpdeskLaporan::query()->find($id) : null;
    }

    private function halaman(string $langkah, array $data = []): View
    {
        $ref = [
            'title' => 'Cek Status Pengajuan - Biro Bisnis dan Kerja Sama PLAI BMD',
            'description' => 'Cek status pengajuan helpdesk dengan kode pengajuan, email, dan OTP.',
        ];

        return view('Guest.Helpdesk.status', array_merge($data, [
            'ref' => $ref,
            'langkah' => $langkah,
        ]));
    }
}
