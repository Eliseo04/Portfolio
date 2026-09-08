<?php

/*
|--------------------------------------------------------------------------
| Portfolio Data Configuration
|--------------------------------------------------------------------------
| Semua data konten portfolio disimpan di sini agar terpisah dari logic
| controller (clean architecture) dan mudah diubah tanpa menyentuh kode.
*/

return [

    'profile' => [
        'name'        => 'MOH. EKA ARDIANSYAH',
        'greeting'    => 'Halo, Saya',
        'roles'       => [
            'Web Developer',
            'Laravel Developer',
            'Backend Developer',
            'Full Stack Enthusiast',
        ],
        'tagline'     => 'Saya merupakan lulusan S1 Informatika yang memiliki minat di bidang Web Development. Berpengalaman mengembangkan aplikasi berbasis Laravel, seperti sistem informasi, website e-commerce, aplikasi WhatsApp Blast berbasis API, serta sistem pemesanan berbasis QR Code.',
        'about'       => 'Saya merupakan lulusan S1 Informatika yang memiliki minat di bidang Web Development. Berpengalaman mengembangkan aplikasi berbasis Laravel, seperti sistem informasi, website e-commerce, aplikasi WhatsApp Blast berbasis API, serta sistem pemesanan berbasis QR Code. Menguasai PHP, Laravel, MySQL, JavaScript, HTML, CSS, Git, dan REST API. Saya memiliki semangat belajar tinggi, mampu bekerja secara mandiri maupun dalam tim, serta siap berkontribusi sebagai Web Developer.',
        'email'       => 'takemicchi292@gmail.com',
        'phone'       => '085648134187',
        'phone_wa'    => '6285648134187',
        'address'     => 'JL Blimbing VII - 431, RT/RW 002/004, Karangduak, Kota Sumenep, Jawa Timur',
        'education'   => 'S1 Informatika - Universitas Wiraraja',
        'photo'       => 'images/profile/profile.jpg',
        'cv_file'     => 'files/CV-Moh-Eka-Ardiansyah.pdf',
        'socials' => [
            'github'    => 'https://github.com/Eliseo04',
            'linkedin'  => 'https://linkedin.com/in/ekaardiansyah',
            'instagram' => 'https://instagram.com/Seo_nhpy',
        ],
    ],

    'stats' => [
        ['label' => 'Tahun Pengalaman', 'value' => 1, 'suffix' => '+'],
        ['label' => 'Project Selesai',  'value' => 6, 'suffix' => '+'],
        ['label' => 'Teknologi Dikuasai', 'value' => 12, 'suffix' => '+'],
        ['label' => 'Sertifikasi',      'value' => 5, 'suffix' => '+'],
    ],

    'experiences' => [
        [
        'icon'        => 'bi-building',
        'period'      => 'Februari 2025 - Mei 2025',
        'position'    => 'Staff Magang',
        'company'     => 'Kantor Kalurahan Pleret',
        'description' => 'Membantu pengelolaan administrasi digital, pengolahan data, serta mendukung proses pengembangan dan pemeliharaan sistem informasi berbasis web.',
    ],
    [
        'icon'        => 'bi-bar-chart-line',
        'period'      => 'Agustus 2026 - Sekarang',
        'position'    => 'Research & Data Monitoring Staff',
        'company'     => 'PT. Polling Center',
        'description' => 'Memonitor data responden yang masuk melalui spreadsheet secara harian dan memverifikasi status quality control (QC) data. Melakukan follow-up pengiriman link survei kepada responden yang telah lolos verifikasi, serta mendokumentasikan log follow-up untuk keperluan tracking dan pelaporan.',
    ],
    
],

    'educations' => [
        [
            'institution' => 'Universitas Wiraraja',
            'program'     => 'S1 Informatika',
            'note'        => 'IPK 3.68',
            'period'      => '2022 - 2026',
            'icon'        => 'bi-mortarboard',
        ],
    ],

    'skills' => [
        ['name' => 'Laravel',         'icon' => 'bi-boxes',         'level' => 90],
        ['name' => 'PHP',             'icon' => 'bi-filetype-php',  'level' => 88],
        ['name' => 'MySQL',           'icon' => 'bi-database',      'level' => 85],
        ['name' => 'Javascript',      'icon' => 'bi-filetype-js',   'level' => 80],
        ['name' => 'HTML',            'icon' => 'bi-filetype-html', 'level' => 95],
        ['name' => 'CSS',             'icon' => 'bi-filetype-css',  'level' => 90],
        ['name' => 'Bootstrap',       'icon' => 'bi-bootstrap',     'level' => 88],
        ['name' => 'Git',             'icon' => 'bi-git',           'level' => 82],
        ['name' => 'Github',          'icon' => 'bi-github',        'level' => 85],
        ['name' => 'REST API',        'icon' => 'bi-cloud-arrow-up','level' => 83],
        ['name' => 'Database Design', 'icon' => 'bi-diagram-3',     'level' => 80],
        ['name' => 'Web Development', 'icon' => 'bi-code-slash',    'level' => 90],
    ],

    'projects' => [
        [
            'name'        => 'Sistem Informasi Manajemen Tugas Akhir',
            'technologies'=> ['Laravel', 'MySQL', 'Bootstrap'],
            'description' => 'Sistem untuk mengelola pengajuan, bimbingan, dan monitoring progres tugas akhir mahasiswa secara digital.',
            'image'       => 'images/projects/project-1.jpg',
            'github'      => '#',
            'demo'        => '#',
        ],
        [
            'name'        => 'Website E-Commerce',
            'technologies'=> ['Laravel', 'MySQL', 'Bootstrap'],
            'description' => 'Platform jual beli online dengan manajemen produk, keranjang belanja, dan sistem transaksi.',
            'image'       => 'images/projects/project-2.jpg',
            'github'      => '#',
            'demo'        => '#',
        ],
        [
            'name'        => 'WhatsApp Blast API',
            'technologies'=> ['Laravel', 'REST API', 'Fonnte API'],
            'description' => 'Aplikasi pengiriman pesan WhatsApp massal terintegrasi dengan Fonnte API untuk kebutuhan notifikasi dan promosi.',
            'image'       => 'images/projects/project-3.jpg',
            'github'      => 'https://github.com/Eliseo04/WABLAST',
            'demo'        => '#',
        ],
        [
            'name'        => 'QR Code Ordering System',
            'technologies'=> ['Laravel', 'MySQL', 'Javascript'],
            'description' => 'Sistem pemesanan berbasis QR Code untuk restoran/cafe, pelanggan dapat memesan langsung dari meja.',
            'image'       => 'images/projects/project-4.jpg',
            'github'      => '#',
            'demo'        => '#',
        ],
        [
            'name'        => 'Company Profile',
            'technologies'=> ['Laravel', 'Bootstrap'],
            'description' => 'Website company profile responsif untuk menampilkan informasi, layanan, dan portofolio perusahaan.',
            'image'       => 'images/projects/project-5.jpg',
            'github'      => '#',
            'demo'        => '#',
        ],
        [
            'name'        => 'Inventory Management System',
            'technologies'=> ['Laravel', 'MySQL'],
            'description' => 'Sistem pengelolaan stok barang masuk dan keluar lengkap dengan laporan dan notifikasi stok minimum.',
            'image'       => 'images/projects/project-6.jpg',
            'github'      => '#',
            'demo'        => '#',
        ],
    ],

    'certificates' => [
        ['name' => 'English Language Test', 'issuer' => 'Universitas Wiraraja', 'icon' => 'bi-translate'],
        ['name' => 'Pelatihan Komputer (Excel & Word)', 'issuer' => 'Lembaga Pelatihan', 'icon' => 'bi-file-earmark-spreadsheet'],
        ['name' => 'Komdigi Talent Scholarship', 'issuer' => 'Kementerian Komunikasi dan Digital', 'icon' => 'bi-award'],
        ['name' => 'Generative AI', 'issuer' => 'Codepolitan', 'icon' => 'bi-robot'],
        ['name' => 'Statistika dan Sains Data', 'issuer' => 'Universitas Brawijaya', 'icon' => 'bi-bar-chart'],
    ],

];
