<?php

namespace App\Services;

use App\Mail\HelpdeskOtpDikirim;
use App\Models\HelpdeskLaporan;
use App\Models\HelpdeskOtp;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Throwable;

class HelpdeskOtpService
{
    public function bolehKirim(HelpdeskLaporan $laporan): bool
    {
        $terakhir = $laporan->otps()->latest('id')->first();

        return $terakhir === null || $terakhir->created_at->lte(now()->subSeconds(60));
    }

    public function kirim(HelpdeskLaporan $laporan): void
    {
        $laporan->otps()->whereNull('used_at')->update(['used_at' => now()]);

        $kode = str_pad((string) random_int(0, 999999), 6, '0', STR_PAD_LEFT);

        $laporan->otps()->create([
            'kode_hash' => Hash::make($kode),
            'expires_at' => now()->addMinutes(HelpdeskOtp::TTL_MINUTES),
            'attempts' => 0,
        ]);

        try {
            Mail::to($laporan->email)->send(new HelpdeskOtpDikirim($laporan, $kode));
        } catch (Throwable $e) {
            report($e);
        }
    }

    public function verifikasi(HelpdeskLaporan $laporan, string $kode): bool
    {
        $otp = $laporan->otps()->latest('id')->first();

        if (! $otp || ! $otp->masihBerlaku()) {
            return false;
        }

        if (! Hash::check($kode, $otp->kode_hash)) {
            $otp->increment('attempts');
            $otp->refresh();

            if ($otp->attempts >= HelpdeskOtp::MAX_ATTEMPTS) {
                $otp->forceFill(['used_at' => now()])->save();
            }

            return false;
        }

        $otp->forceFill(['used_at' => now()])->save();

        return true;
    }
}
