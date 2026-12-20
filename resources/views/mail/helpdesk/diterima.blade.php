<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <title>Pengajuan kemitraan diterima</title>
</head>
<body style="font-family: sans-serif; color: #003049; line-height: 1.5;">
    <p>Halo {{ $laporan->nama }},</p>
    <p>Pengajuan kemitraan Anda sudah tercatat. Simpan kode berikut untuk mengecek status sewaktu-waktu.</p>
    <p style="font-size: 20px; font-weight: bold; letter-spacing: 0.04em;">{{ $laporan->kode }}</p>
    <p>Saat mengecek status, masukkan kode ini bersama email {{ $laporan->email }}. Sistem akan mengirim OTP ke email tersebut untuk memastikan yang membuka pengajuan adalah pemohonnya.</p>
    <p><strong>Bidang kolaborasi:</strong> {{ $laporan->kategoriLabel() }}</p>
    <p>Tim Biro Bisnis dan Kerja Sama akan meninjau pesan ini pada jam kerja.</p>
</body>
</html>
