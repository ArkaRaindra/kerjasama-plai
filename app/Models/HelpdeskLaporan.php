<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class HelpdeskLaporan extends Model
{
    public const BARU = 'baru';

    public const DIPROSES = 'diproses';

    public const MENUNGGU_INFORMASI = 'menunggu_informasi';

    public const SELESAI = 'selesai';

    public const DITUTUP = 'ditutup';

    public const KATEGORI_LAINNYA = 'Lain-lain';

    public const KATEGORI_KEMITRAAN = [
        'Pendidikan & Kurikulum Bersama',
        'Magang & Studi Independen',
        'Riset Terapan & Joint Research',
        'Prototipe & Hilirisasi',
        'Pelatihan Industri',
        'Sponsorship & Forum Teknologi',
        'Konsultasi & Layanan Laboratorium',
        'Inkubasi Startup',
        'Informasi Kemitraan Lainnya',
        self::KATEGORI_LAINNYA,
    ];

    protected $fillable = [
        'kode',
        'nama',
        'email',
        'kategori',
        'kategori_lainnya',
        'nim',
        'organisasi',
        'telepon',
        'persetujuan_pada',
        'pesan',
        'status',
        'tanggapan',
        'catatan_internal',
    ];

    public static function statusLabels(): array
    {
        return [
            self::BARU => 'Baru',
            self::DIPROSES => 'Diproses',
            self::MENUNGGU_INFORMASI => 'Menunggu informasi',
            self::SELESAI => 'Selesai',
            self::DITUTUP => 'Ditutup',
        ];
    }

    public function statusLabel(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }

    public function kategoriLabel(): string
    {
        if ($this->kategori === self::KATEGORI_LAINNYA && filled($this->kategori_lainnya)) {
            return self::KATEGORI_LAINNYA.': '.$this->kategori_lainnya;
        }

        return (string) $this->kategori;
    }

    public function statusTone(): string
    {
        return match ($this->status) {
            self::BARU => 'bg-[#DBEAFE] text-[#1D4ED8]',
            self::DIPROSES => 'bg-[#FEF3C7] text-[#A16207]',
            self::SELESAI => 'bg-[#DCFCE7] text-[#166534]',
            self::DITUTUP => 'bg-[#F8E7E4] text-[#A82B1B]',
            default => 'bg-[#EEF2F6] text-[#5C6770]',
        };
    }

    public static function buatKode(): string
    {
        $huruf = 'ABCDEFGHJKLMNPQRSTUVWXYZ23456789';
        $panjang = strlen($huruf) - 1;

        do {
            $akhir = '';
            for ($i = 0; $i < 4; $i++) {
                $akhir .= $huruf[random_int(0, $panjang)];
            }

            $kode = 'KSM-'.now()->format('ymd').'-'.$akhir;
        } while (static::query()->where('kode', $kode)->exists());

        return $kode;
    }

    public static function cari(string $kode, string $email): ?self
    {
        return static::query()
            ->where('kode', strtoupper(trim($kode)))
            ->where('email', strtolower(trim($email)))
            ->first();
    }

    public function otps(): HasMany
    {
        return $this->hasMany(HelpdeskOtp::class);
    }

    protected function kode(): Attribute
    {
        return Attribute::set(fn (string $value): string => strtoupper(trim($value)));
    }

    protected function email(): Attribute
    {
        return Attribute::set(fn (string $value): string => strtolower(trim($value)));
    }
}
