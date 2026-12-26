<?php

return [
    /*
     | Event accent yang aktif sekarang.
     | Isi slug preset di bawah, atau 'none' untuk mematikan.
     | Bisa dioverride dari .env: EVENT_THEME=natal
     */
    'active' => env('EVENT_THEME', 'natal'),

    'presets' => [
        'natal' => [
            'label' => 'Natal & Tahun Baru',
            'greeting' => 'Selamat Natal & Tahun Baru',
            'until' => '2027-01-07', // otomatis nonaktif setelah tanggal ini
        ],
    ],
];
