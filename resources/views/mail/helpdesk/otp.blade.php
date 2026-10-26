<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Kode verifikasi pengajuan</title>
</head>
<body style="font-family: sans-serif; color: #003049; line-height: 1.5;">
    <p>Halo {{ $laporan->nama }},</p>
    <p>Gunakan kode verifikasi berikut untuk melihat status pengajuan <strong>{{ $laporan->kode }}</strong>. Kode berlaku 10 menit.</p>
    <p style="font-size: 28px; font-weight: bold; letter-spacing: 0.2em;">{{ $otp }}</p>
    <p>Jika Anda tidak meminta kode ini, abaikan email ini. Jangan meneruskan OTP kepada orang lain.</p>
</body>
</html>
