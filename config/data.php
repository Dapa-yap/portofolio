<?php
// ============================================================
//  SEMUA ISI PORTOFOLIO DIEDIT DI SINI
//  Path gambar/file relatif terhadap folder assets/
//  Ganti file .svg dengan foto .jpg/.png milikmu lalu ubah namanya di sini.
//
//  Teks dua bahasa ditulis:  $b('versi Indonesia', 'English version')
//  Nama orang, URL, dan path gambar cukup string biasa.
// ============================================================
$b = fn($id, $en) => ['id' => $id, 'en' => $en];

return [
    'site' => [
        'title'       => $b('Portofolio | Daffa Dwi Nugroho', 'Portfolio | Daffa Dwi Nugroho'),
        'description' => $b('Portofolio Daffa Dwi Nugroho: proyek, sertifikat, dan penghargaan.',
                            'Portfolio of Daffa Dwi Nugroho: projects, certificates, and awards.'),
    ],
    'home' => [
        'welcome' => $b('SELAMAT DATANG DI PORTOFOLIO SAYA', 'WELCOME TO MY PORTFOLIO'),
    ],
    'profile' => [
        'name'  => 'Daffa Dwi Nugroho',
        'bio'   => $b(
            'Sebagai mahasiswa jurusan teknologi, aku berfokus pada pengembangan teknologi yang tidak hanya fungsional, tetapi juga menghadirkan pengalaman digital yang menarik dan berdampak.',
            'As a technology student, I focus on developing technology that is not only functional, but also delivers engaging and impactful digital experiences.'
        ),
        'photo' => 'img/dawwi.jpeg    ',
        'cv'    => 'files/cv.pdf',
    ],
    'education' => [
        ['title' => 'State Polytechnic of Malang', 'role' => 'Information Technology Education', 'meta' => $b('Teknik Informatika · Sarjana Terapan', 'Informatics Engineering · Applied Bachelor Degree'), 'period' => $b('2025 – Sekarang', '2025 – Present')],
        ['title' => $b('Sekolah Menengah Atas', 'Senior High School'),    'role' => 'SMAN 01 BATU',            'meta' => $b('Kota Batu', 'Batu City'),     'period' => '2022 – 2025'],
        ['title' => $b('Sekolah Menengah Pertama', 'Junior High School'), 'role' => 'SMP ISLAM 01 BATU',       'meta' => $b('Kota Batu', 'Batu City'),     'period' => '2020 – 2022'],
        ['title' => $b('Sekolah Dasar', 'Elementary School'),             'role' => 'SDN TLOGOMAS 02 MALANG',  'meta' => $b('Kota Malang', 'Malang City'), 'period' => '2016 – 2022'],
    ],
    'experience' => [
        ['title' => 'Study Excursie',                 'role' => $b('Ketua Pelaksana', 'Event Chairperson'),                                          'meta' => 'Kampus · Community', 'period' => '2026'],
        ['title' => 'Open Recruitment HMTI',          'role' => $b('Koordinator Lapangan', 'Field Coordinator'),                                     'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Expo Kelembagaan HMTI',          'role' => $b('Koordinator Lapangan', 'Field Coordinator'),                                     'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Malam Keakraban HMTI',           'role' => $b('Koordinator Pubdekdok', 'Publication, Decoration & Documentation Coordinator'),   'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Prastudi Mahasiswa Baru JTI',    'role' => $b('Anggota Pubdekdok', 'Publication, Decoration & Documentation Member'),           'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Seminar Nasional HMTI',          'role' => $b('Anggota Pubdekdok', 'Publication, Decoration & Documentation Member'),           'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Semarak Pekan Olahraga HMTI',    'role' => $b('Anggota Pubdekdok', 'Publication, Decoration & Documentation Member'),           'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Dies Natalis HMTI',              'role' => $b('Anggota Humas', 'Public Relations Member'),                                      'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Dialog Dosen Mahasiswa JTI',     'role' => $b('Anggota Perlengkapan', 'Logistics Member'),                                      'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Pemilihan Ketua Umum HMTI',      'role' => $b('Anggota Perlengkapan', 'Logistics Member'),                                      'meta' => 'Malang', 'period' => '2026'],
        ['title' => 'Karang Taruna Areng-Areng',      'role' => $b('Sie Pubdekdok', 'Publication, Decoration & Documentation Division'),             'meta' => $b('Organisasi Masyarakat', 'Community Organization'), 'period' => '2025 – 2026'],
        ['title' => $b('Olimpiade Sains Nasional (OSN-K)', 'National Science Olympiad (OSN-K)'),         'role' => $b('Perwakilan Sekolah', 'School Representative'), 'meta' => 'SMP ISLAM 01 BATU', 'period' => '2021'],
        ['title' => 'Green School Festival',          'role' => $b('Perwakilan Sekolah', 'School Representative'),                                    'meta' => 'SDN TLOGOMAS 02 MALANG', 'period' => '2017 & 2018'],
                ['title' => $b('Bimbingan UTBK 2026', 'UTBK 2026 Tutoring'), 'role' => $b('Tutor', 'Tutor'), 'meta' => $b('Bimbingan Belajar', 'Tutoring Program'), 'period' => '2026'],
    ],
    'projects' => [
         ['title' => 'KostKu', 'desc' => $b('Sistem informasi pengelolaan kost: calon penghuni bisa melihat kamar kosong, booking kamar, dan menjadwalkan survey. Dibangun dengan PHP dan di-deploy di Railway.', 'A boarding house management system: prospective tenants can browse available rooms, book, and schedule a survey. Built with PHP and deployed on Railway.'), 'image' => 'img/project-kostku.png', 'url' => 'https://kostku.up.railway.app/guest/index.php'],
        ['title' => 'RujukCepat Website', 'desc' => $b('Ekosistem digital yang menghubungkan masyarakat, rumah sakit, dan apotek dalam satu layanan.', 'A digital ecosystem that connects the public, hospitals, and pharmacies in a single service.'), 'image' => 'img/project-2.svg', 'url' => '#'],
        ['title' => 'RisetIn',            'desc' => $b('Platform berbasis AI yang mempercepat proses penelitian dengan menghubungkan mahasiswa dan industri.', 'An AI-powered platform that speeds up research by connecting students and industry.'), 'image' => 'img/project-3.svg', 'url' => '#'],
        ['title' => $b('Proyek Keempat', 'Fourth Project'), 'desc' => $b('Deskripsi singkat proyek kamu ditulis di sini.', 'A short description of your project goes here.'), 'image' => 'img/project-4.svg', 'url' => '#'],
        ['title' => $b('Proyek Kelima', 'Fifth Project'),   'desc' => $b('Deskripsi singkat proyek kamu ditulis di sini.', 'A short description of your project goes here.'), 'image' => 'img/project-5.svg', 'url' => '#'],
        ['title' => $b('Proyek Keenam', 'Sixth Project'),   'desc' => $b('Deskripsi singkat proyek kamu ditulis di sini.', 'A short description of your project goes here.'), 'image' => 'img/project-6.svg', 'url' => '#'],
    ],
    'certificates' => [
    ['title' => $b('Peserta Lomba Poster SEMSCHOL x PHCT', 'Poster Competition Participant, SEMSCHOL x PHCT'), 'image' => 'img/cert-semschol.jpg'],
],
'awards' => [
    ['title' => $b('Juara 1 MLBB', '1st Place MLBB'),                           'image' => 'img/award-mlbb.jpg'],
    ['title' => $b('Medali Emas KAPENUS 2024', 'KAPENUS 2024 Gold Medal'),      'image' => 'img/award-kapenus.jpg'],
    ['title' => $b('Medali Perak Olimpiade 2024', 'Olympiad 2024 Silver Medal'), 'image' => 'img/award-universityid.jpg'],
],
    'socials' => [
        ['name' => "Let's Connect", 'handle' => 'Daffa Dwi Nugroho', 'url' => '#',                                      'icon' => 'in', 'bg' => '#0a66c2'],
        ['name' => 'Instagram',     'handle' => '@daffa_dwiiiii',    'url' => 'https://instagram.com/daffa_dwiiiii', 'icon' => '◎',  'bg' => 'linear-gradient(45deg,#f9a03f,#d6249f,#5851db)'],
        ['name' => 'GitHub',        'handle' => '@DapadanYap',       'url' => 'https://github.com/DapadanYap',       'icon' => '⌥',  'bg' => '#111'],
        ['name' => 'TikTok',        'handle' => '@uDapaaaaa',        'url' => 'https://tiktok.com/@uDapaaaaa',       'icon' => '♪',  'bg' => '#111'],
    ],
];