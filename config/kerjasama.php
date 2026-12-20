<?php

return [
    /*
     * Alamat email resmi Biro Bisnis dan Kerja Sama serta Humas.
     * Isi melalui .env dengan alamat resmi yang telah dikonfirmasi pengelola.
     * Nilai bawaan null berarti alamat belum dipublikasikan.
     */
    'emails' => [
        'kerjasama' => env('KERJASAMA_EMAIL'),
        'humas' => env('KERJASAMA_HUMAS_EMAIL'),
    ],
];
