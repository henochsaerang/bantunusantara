<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Identitas Platform
    |--------------------------------------------------------------------------
    */

    'name' => 'BantuNusantara',

    'tagline' => 'Platform Crowdfunding & Live Crisis Humanitarian Tracker',

    /*
    |--------------------------------------------------------------------------
    | Batasan Kepatuhan Finansial (Anti-Pencucian Uang)
    |--------------------------------------------------------------------------
    | Donasi anonim dibatasi maksimal Rp 1.000.000. Di atas nominal tersebut,
    | donatur wajib mengisi nama asli (identitas) sesuai prinsip KYC ringan.
    */

    'anonymous_limit' => 1_000_000,

    'minimum_donation' => 10_000,

    'quick_amounts' => [50_000, 100_000, 250_000, 500_000, 1_000_000, 2_500_000],

    'payment_methods' => [
        'QRIS' => [
            'label' => 'QRIS',
            'note' => 'Semua e-wallet & mobile banking',
        ],
        'VA BCA' => [
            'label' => 'VA BCA',
            'note' => 'Virtual Account BCA',
        ],
        'VA Mandiri' => [
            'label' => 'VA Mandiri',
            'note' => 'Virtual Account Mandiri',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Klasifikasi Kampanye
    |--------------------------------------------------------------------------
    */

    'categories' => [
        'konflik_sosial' => [
            'label' => 'Konflik Sosial',
            'icon' => 'shield',
            'description' => 'Evakuasi, perlindungan, dan bantuan bagi warga terdampak konflik.',
        ],
        'bencana_alam' => [
            'label' => 'Bencana Alam',
            'icon' => 'storm',
            'description' => 'Gempa, banjir, longsor, erupsi, dan bencana hidrometeorologi.',
        ],
        'medis_darurat' => [
            'label' => 'Medis Darurat',
            'icon' => 'medical',
            'description' => 'Layanan kesehatan darurat, obat-obatan, dan rujukan korban.',
        ],
    ],

    'campaign_status' => [
        'pending' => 'Menunggu Verifikasi',
        'approved' => 'Terverifikasi',
        'urgent' => 'Darurat',
        'closed' => 'Ditutup',
        'rejected' => 'Ditolak',
    ],

    'impact_status' => [
        'unverified' => 'Menunggu Verifikasi',
        'verified' => 'Terverifikasi',
        'rejected' => 'Ditolak',
    ],

    'disbursement_status' => [
        'requested' => 'Menunggu Persetujuan',
        'approved' => 'Disetujui',
        'disbursed' => 'Sudah Disalurkan',
        'rejected' => 'Ditolak',
    ],

    /*
    |--------------------------------------------------------------------------
    | Batas Masa Aktif Kampanye
    |--------------------------------------------------------------------------
    */

    'max_campaign_days' => 120,

    'media' => [
        'max_photos' => 4,
        'max_documents' => 3,
        'max_image_kb' => 4_096,
        'max_document_kb' => 5_120,
    ],

    /*
    |--------------------------------------------------------------------------
    | Filter Konten (UU ITE — Anti-Hoaks & Ujaran Kebencian)
    |--------------------------------------------------------------------------
    | Filter sederhana berbasis kata kunci. Pada produksi, lengkapi dengan
    | layanan moderasi teks + proses banding manusia.
    */

    'prohibited_terms' => [
        'bunuh',
        'bantai',
        'habisi',
        'ganyang',
        'sembelih',
        'kafir',
        'sesat',
        'pribumi',
        'penjajah',
        'bangsat',
        'anjing',
        'babi',
        'monyet',
        'hancurkan',
        'usir mereka',
    ],

    /*
    |--------------------------------------------------------------------------
    | Narasi Kepatuhan (ditampilkan di UI)
    |--------------------------------------------------------------------------
    */

    'legal_disclaimer' => 'Platform Tanggap Darurat Kemanusiaan — Dilengkapi Sistem Verifikasi Otoritatif & Enkripsi Data Pribadi (UU PDP & Regulasi PUB)',

    'privacy_note' => 'Kami tidak pernah meminta nama korban, NIK, atau alamat rumah. Data dampak disimpan sebagai angka agregat per posko.',

];
