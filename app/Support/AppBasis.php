<?php

namespace App\Support;

/**
 * Jawaban tetap untuk "dasar hukumnya apa?" per modul dan per isian formulir.
 *
 * 8 Des 2026: user minta Asisten menjawab benar soal dasar hukum setiap modul
 * dan setiap isian. Sebelumnya pertanyaan ini dijawab ringkasan riset
 * internal ("Hasil pengecekan 7 fitur: 2 sesuai sebagian ...") atau potongan
 * SOP. Isinya diambil dari PPT "Rancangan BSSN ISMS": slide modul (baris
 * "Dasar aturan") dan slide "Pilihan isian" (tabel Isian, Pilihan, Bunyi
 * aturan, Asal). Polanya sama dengan PPT: kutipan, lalu "Artinya" dengan
 * bahasa sehari-hari. Nama peraturan hanya muncul di sini, yaitu saat
 * pengguna memang menanyakan dasar hukumnya; halaman web tidak memuat pasal.
 */
class AppBasis
{
    /** Kata yang menandai pertanyaan dasar hukum. */
    private const CUE = '/\b(dasar|dasarnya|landasan|landasannya|payung hukum|aturan|aturannya|regulasi|regulasinya|peraturan|peraturannya|hukum|hukumnya|pasal)\b/u';

    /** Pertanyaan daftar sumber atau status peraturan dijawab riset (AppAssistant::researchAnswer). */
    private const SKIP = '/\b(sumber|referensi|rujukan|masih berlaku|berlaku|dicabut|daftar)\b/u';

    /** Halaman Asisten (GuidesConversation::PAGES) yang memakai dasar modul lain. */
    private const PAGE_TO_MODULE = ['tiket' => 'layanan', 'keahlian' => 'pengetahuan', 'tanya' => 'pengetahuan'];

    /** Dasar tiap modul: slide modul di PPT. */
    public const MODULES = [
        'sdm' => [
            'label' => 'Manajemen SDM',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 51 ayat (1)',
            'kutipan' => 'Manajemen sumber daya manusia … bertujuan untuk menjamin keberlangsungan dan peningkatan mutu layanan dalam SPBE.',
            'artinya' => 'pegawai dikelola supaya layanan tetap jalan dan makin baik.',
            'pendukung' => 'PermenPANRB 5/2020 (Pedoman Manajemen Risiko SPBE) punya kategori risiko khusus untuk SDM.',
            'catatan' => 'Pedoman khusus Manajemen SDM SPBE belum terbit.',
        ],
        'pengetahuan' => [
            'label' => 'Manajemen Pengetahuan',
            'aturan' => 'Peraturan BRIN 2/2024 tentang Manajemen Pengetahuan SPBE, Pasal 2 huruf e',
            'kutipan' => 'memperkecil dampak risiko dari penurunan atau hilangnya pengetahuan dari organisasi akibat mutasi dan pensiun pegawai',
            'artinya' => 'ilmu jangan ikut hilang saat pegawai pindah atau pensiun.',
            'pendukung' => 'Perpres 95/2018 Pasal 52 (manajemen pengetahuan).',
        ],
        'aset' => [
            'label' => 'Manajemen Aset',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 50 ayat (1)',
            'kutipan' => '… menjamin ketersediaan dan optimalisasi pemanfaatan aset teknologi informasi dan komunikasi dalam SPBE.',
            'artinya' => 'perangkat harus siap dipakai dan dimanfaatkan dengan baik.',
            'pendukung' => 'Permenkomdigi 12/2026 (pedoman Manajemen Aset TIK) dan Peraturan BSSN 4/2021 Pasal 10 (semua aset harus didaftar).',
        ],
        'keamanan' => [
            'label' => 'Manajemen Keamanan Informasi',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 48 ayat (1)',
            'kutipan' => '… menjamin keberlangsungan SPBE dengan meminimalkan dampak risiko keamanan informasi.',
            'artinya' => 'kalau ada masalah keamanan, akibatnya dibuat sekecil mungkin.',
            'pendukung' => 'Peraturan BSSN 4/2021 Pasal 8 (lima jenis program kerja keamanan).',
        ],
        'risiko' => [
            'label' => 'Manajemen Risiko',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 47 ayat (1)',
            'kutipan' => 'Manajemen risiko … bertujuan untuk menjamin keberlangsungan SPBE dengan meminimalkan dampak risiko dalam SPBE.',
            'artinya' => 'risiko diurus supaya layanan tetap jalan.',
            'pendukung' => 'PermenPANRB 5/2020 (Pedoman Manajemen Risiko SPBE): cara menghitung besar risiko, kategori, dan cara menanganinya.',
        ],
        'perubahan' => [
            'label' => 'Manajemen Perubahan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 53 ayat (1)',
            'kutipan' => '… menjamin keberlangsungan dan meningkatkan kualitas Layanan SPBE melalui pengendalian perubahan yang terjadi dalam SPBE.',
            'artinya' => 'perubahan harus dikendalikan supaya layanan tetap jalan dan makin baik.',
            'catatan' => 'Pedoman khusus Manajemen Perubahan SPBE belum terbit.',
        ],
        'layanan' => [
            'label' => 'Manajemen Layanan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 54 ayat (3)',
            'kutipan' => 'Pelayanan Pengguna SPBE … merupakan kegiatan pelayanan terhadap keluhan, gangguan, masalah, permintaan, dan perubahan Layanan SPBE …',
            'artinya' => 'keluhan, gangguan, dan permintaan pengguna harus dilayani.',
            'pendukung' => 'Permenkomdigi 12/2026 Lampiran II (pedoman Manajemen Layanan: katalog layanan, target ketersediaan, penanganan gangguan).',
        ],
        'data_informasi' => [
            'label' => 'Manajemen Data & Informasi',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 49 ayat (1)',
            'kutipan' => '… menjamin terwujudnya data yang akurat, mutakhir, terintegrasi, dan dapat diakses …',
            'artinya' => 'data harus benar, terbaru, tersambung, dan mudah dibuka.',
            'pendukung' => 'Permen PPN/Bappenas 16/2020 (Manajemen Data SPBE).',
        ],
        'bukti' => [
            'label' => 'Evaluasi Bukti Dukung',
            'aturan' => 'PermenPANRB 8/2026 tentang Evaluasi Kinerja Pemerintah Digital, Bab II huruf D',
            'kutipan' => '… Tim Asesor Internal memberikan nilai tingkat kematangan dan penjelasannya berdasarkan bukti pendukung yang diperoleh.',
            'artinya' => 'nilai diberikan berdasarkan bukti yang ada. Pemeriksaan di aplikasi hanya latihan; nilai resmi tetap dari asesor.',
        ],
    ];

    /**
     * Dasar tiap isian: slide "Pilihan isian" di PPT, ditambah isian yang
     * sering ditanyakan (pemohon, pegawai/kode, verifikasi).
     * modules: halaman Asisten tempat isian itu ada; null = semua halaman.
     */
    public const FIELDS = [
        'verifikasi' => [
            'match' => '/\b(verifikasi\w*|diverifikasi|memverifikasi|menyetujui|disetujui|persetujuan|diperiksa|memeriksa|pemeriksaan|admin)\b/u',
            'modules' => null,
            'label' => 'Pemeriksaan (verifikasi) oleh admin modul',
            'aturan' => 'Permenkomdigi 6/2025 tentang Standar Teknis Aplikasi SPBE, Pasal 9 ayat (5) huruf f',
            'kutipan' => 'rancangan kendali internal yang diperlukan dalam proses validasi, otorisasi, dan pencatatan aktivitas',
            'artinya' => 'data harus diperiksa, disetujui, dan dicatat. Karena itu petugas mengisi dan admin modul memeriksa.',
            'catatan' => 'Pendukungnya PermenPANRB 5/2020, yang menyebut reviu berjenjang (pekerjaan diperiksa orang lain) sebagai bentuk pengendalian, dan Permenkomdigi 6/2025 Pasal 9 ayat (5) huruf d tentang pembagian hak akses dan peran pengguna.',
        ],
        'pemohon' => [
            'match' => '/\bpemohon\b/u',
            'modules' => null,
            'label' => 'Nama Pemohon (tiket helpdesk)',
            'pilihan' => 'tidak ada pilihan, nama orang yang melapor diketik',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 54 ayat (3)',
            'kutipan' => 'kegiatan pelayanan terhadap keluhan, gangguan, masalah, permintaan, dan perubahan Layanan SPBE dari Pengguna SPBE.',
            'artinya' => 'pemohon adalah pengguna yang meminta dilayani, jadi namanya dicatat di tiket.',
        ],
        'kode' => [
            'match' => '/\b(kode|pegawai|personil|personel)\b/u',
            'modules' => null,
            'label' => 'Kode Aset dan isian Pegawai (Kode Personil)',
            'aturan' => 'Permenkomdigi 6/2025 tentang Standar Teknis Aplikasi SPBE, Pasal 9 ayat (5) huruf c',
            'kutipan' => 'pemetaan dan keterhubungan fungsi dan basis data dalam Aplikasi SPBE',
            'artinya' => 'harus jelas data yang satu tersambung ke data yang mana. Kode Aset dan Kode Personil adalah penyambungnya.',
            'catatan' => 'Orang dicatat dengan kode, bukan NIP, karena UU 27/2022 tentang Pelindungan Data Pribadi Pasal 16 meminta data pribadi diambil seperlunya. Bentuk kodenya pilihan kami.',
        ],
        // Manajemen Aset
        'kategori_aset' => [
            'match' => '/\bkategori\b/u',
            'modules' => ['aset'],
            'label' => 'Kategori Aset',
            'pilihan' => 'Perangkat Keras, Perangkat Lunak, Data & Informasi, Sarana Pendukung, SDM & Pihak Ketiga',
            'asal' => 'dari Excel instansi',
            'aturan' => 'Peraturan BSSN 4/2021, Pasal 10 huruf a',
            'kutipan' => 'menginventarisasi seluruh aset SPBE meliputi data dan informasi, aplikasi, dan infrastruktur',
            'artinya' => 'semua data, aplikasi, dan perangkat harus didaftar. Tiga kategori pertama disebut langsung di aturan. Sarana Pendukung dan SDM & Pihak Ketiga ikut dicatat karena pedoman risiko menyebut keduanya sebagai sumber risiko.',
        ],
        'jenis_aset' => [
            'match' => '/\b(jenis aset|jenis|sub klasifikasi)\b/u',
            'modules' => ['aset'],
            'label' => 'Jenis Aset',
            'pilihan' => '11 saran, misalnya Server, PC/Laptop, Aplikasi Berbasis Website, Formulir. Boleh diketik sendiri',
            'asal' => 'dari Excel instansi',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran I',
            'kutipan' => 'mengidentifikasi metadata dari setiap perangkat keras (infrastruktur) dan perangkat lunak (aplikasi)',
            'artinya' => 'setiap perangkat dan aplikasi dicatat rinciannya. Jenis Aset adalah rincian itu.',
        ],
        'cia' => [
            'match' => '/\b(kerahasiaan|integritas|ketersediaan|cia)\b/u',
            'modules' => ['aset'],
            'label' => 'Kerahasiaan, Integritas, Ketersediaan',
            'pilihan' => 'nilai 1 sampai 5',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 40 ayat (1)',
            'kutipan' => 'Keamanan SPBE mencakup penjaminan kerahasiaan, keutuhan, ketersediaan, keaslian, dan kenirsangkalan …',
            'artinya' => 'aturan menyebut lima hal yang harus dijaga. Aplikasi menilai tiga yang paling umum: seberapa rahasia, seberapa harus utuh, dan seberapa harus selalu bisa dipakai. Angka 1–5 dipilih supaya mudah.',
        ],
        'kritikalitas' => [
            'match' => '/\bkritikalitas\b/u',
            'modules' => null,
            'label' => 'Kritikalitas (dihitung otomatis)',
            'pilihan' => 'Rendah, Sedang, Tinggi, Kritis, diambil dari nilai Kerahasiaan, Integritas, atau Ketersediaan yang paling tinggi',
            'asal' => 'standar internasional (NIST FIPS 199)',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 46 ayat (4)',
            'kutipan' => 'Dalam hal Standar Nasional Indonesia … belum tersedia, pelaksanaan Manajemen SPBE dapat berpedoman pada standar internasional.',
            'artinya' => 'aturan Indonesia belum mengatur cara menghitungnya, jadi dipakai cara standar internasional: ambil nilai yang paling tinggi.',
            'catatan' => 'Batas angkanya (5 Kritis, 4 Tinggi, 3 Sedang, 1–2 Rendah) perlu disahkan instansi.',
        ],
        'status_aset' => [
            'match' => '/\bstatus\b/u',
            'modules' => ['aset'],
            'label' => 'Status Aset',
            'pilihan' => 'Aktif, Non-Aktif, Layak, Rusak Ringan, Rusak Berat, ASN, Non-ASN',
            'asal' => 'dari Excel instansi',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran I',
            'kutipan' => 'dalam hal hasil uji kelaikannya tidak laik, maka Aset TIK SPBE dapat dinonaktifkan',
            'artinya' => 'aset yang sudah tidak layak boleh dinonaktifkan.',
            'catatan' => 'Untuk Rusak Ringan dan ASN/Non-ASN belum ditemukan aturannya.',
        ],
        // Manajemen Risiko
        'kategori_risiko' => [
            'match' => '/\bkategori\b/u',
            'modules' => ['risiko'],
            'label' => 'Kategori Risiko',
            'pilihan' => 'Operasional, Teknis, Sumber Daya Manusia, Pihak Ketiga, Kepatuhan & Legal, Bencana Alam',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Kategori Risiko SPBE dimungkinkan untuk disesuaikan dengan konteks dan kebutuhan di masing-masing Instansi …',
            'artinya' => 'pedoman punya 16 kategori dan instansi boleh menyesuaikannya. Aplikasi meringkasnya menjadi 6.',
        ],
        'level_risiko' => [
            'match' => '/\b(level|tingkat|besar risiko|besaran)\b/u',
            'modules' => ['risiko'],
            'label' => 'Level Risiko (dihitung otomatis)',
            'pilihan' => 'ada 4 level: Rendah, Sedang, Tinggi, Kritis. Dihitung dari Kemungkinan × Dampak: 1–2 Rendah, 3–5 Sedang, 6–8 Tinggi, 9 ke atas Kritis',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Instansi Pusat dan Pemerintah Daerah dapat menggunakan 3 level, 4 level, 5 level, atau level Risiko SPBE lainnya …',
            'artinya' => 'jumlah level boleh dipilih instansi, dan besar risiko dihitung dari seberapa mungkin dan seberapa parah. Aplikasi memakai 4 level.',
            'catatan' => 'Batas angkanya perlu disahkan pimpinan. Kalau asetnya penting atau orangnya berisiko besar, level naik satu tingkat; aturan ini pilihan kami dan juga perlu disetujui pimpinan.',
        ],
        'kemungkinan_dampak' => [
            'match' => '/\b(kemungkinan|dampak)\b/u',
            'modules' => ['risiko'],
            'label' => 'Kemungkinan dan Dampak',
            'pilihan' => 'Rendah, Sedang, Tinggi, Kritis (nilai 1 sampai 4)',
            'asal' => 'sama dengan aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Instansi Pusat dan Pemerintah Daerah dapat menggunakan 3 level, 4 level, 5 level, atau level kemungkinan lainnya …',
            'artinya' => 'jumlah tingkat boleh dipilih instansi. Aplikasi memakai 4 tingkat yang sama untuk kemungkinan dan dampak supaya mudah dipilih.',
        ],
        'strategi' => [
            'match' => '/\b(strategi|mitigasi|dialihkan|dihindari)\b/u',
            'modules' => ['risiko'],
            'label' => 'Strategi Penanganan',
            'pilihan' => 'Mitigasi, Diterima, Dialihkan, Dihindari',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Mitigasi risiko dilakukan dengan cara mengurangi level kemungkinan dan/atau level dampak dari Risiko SPBE.',
            'artinya' => 'empat pilihan ini sama dengan empat cara menangani risiko di pedoman.',
            'catatan' => 'Pedoman punya satu cara lagi, Eskalasi (diserahkan ke atasan), yang belum ada di aplikasi.',
        ],
        'status_risiko' => [
            'match' => '/\bstatus\b/u',
            'modules' => ['risiko'],
            'label' => 'Status Risiko',
            'pilihan' => 'Terbuka, Dalam Penanganan, Pemantauan, Selesai',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 47 ayat (2)',
            'kutipan' => 'Manajemen risiko dilakukan melalui serangkaian proses identifikasi, analisis, pengendalian, pemantauan, dan evaluasi …',
            'artinya' => 'status mengikuti urutan kerja itu: dikenali, ditangani, diawasi, lalu selesai.',
        ],
        // Manajemen Keamanan Informasi
        'program_kerja' => [
            'match' => '/\b(program kerja|program|target|realisasi)\b/u',
            'modules' => ['keamanan'],
            'label' => 'Program Kerja',
            'pilihan' => 'diketik sendiri. Isi dengan salah satu dari lima jenis program, lalu isi target dan realisasinya tiap tahun',
            'asal' => 'isian bebas',
            'aturan' => 'Peraturan BSSN 4/2021, Pasal 8 ayat (3)',
            'kutipan' => 'a. edukasi kesadaran Keamanan SPBE; b. penilaian kerentanan Keamanan SPBE; c. peningkatan Keamanan SPBE; d. penanganan insiden Keamanan SPBE; dan e. audit Keamanan SPBE.',
            'artinya' => 'program keamanan paling sedikit lima macam itu. Tulis salah satunya di Program Kerja.',
        ],
        // Manajemen SDM
        'kategori_sdm' => [
            'match' => '/\bkategori\b/u',
            'modules' => ['sdm'],
            'label' => 'Kategori (Manajemen SDM)',
            'pilihan' => 'diketik sendiri, misalnya ketergantungan pada satu orang atau vendor',
            'asal' => 'isian bebas',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Sumber Daya Manusia SPBE, merupakan Risiko SPBE yang berkaitan dengan SDM yang bekerja sebagai penggerak penerapan SPBE',
            'artinya' => 'pedoman risiko punya kategori khusus untuk risiko yang menyangkut orang.',
        ],
        'tingkat_risiko' => [
            'match' => '/\b(level|tingkat)\b/u',
            'modules' => ['sdm', 'data_informasi', 'perubahan'],
            'label' => 'Tingkat Risiko',
            'pilihan' => 'Rendah, Sedang, Tinggi, Kritis',
            'asal' => 'sama dengan aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Instansi Pusat dan Pemerintah Daerah dapat menggunakan 3 level, 4 level, 5 level, atau level Risiko SPBE lainnya …',
            'artinya' => 'jumlah tingkat boleh dipilih instansi. Aplikasi memakai 4 tingkat, sama dengan Manajemen Risiko.',
        ],
        'status_sdm_data' => [
            'match' => '/\b(status|aktif terkendali)\b/u',
            'modules' => ['sdm', 'data_informasi'],
            'label' => 'Status (Manajemen SDM dan Data & Informasi)',
            'pilihan' => 'Diajukan, Aktif Terkendali, lalu Selesai (SDM) atau Ditolak (Data & Informasi)',
            'asal' => 'dari Excel instansi',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Selera Risiko SPBE bertujuan untuk memberikan acuan dalam penentuan batas toleransi terhadap besaran Risiko SPBE yang dapat diterima.',
            'artinya' => 'Aktif Terkendali berarti risikonya masih ada, tetapi sudah di bawah batas yang bisa diterima.',
        ],
        // Manajemen Data & Informasi dan Manajemen Perubahan
        'jenis_risiko' => [
            'match' => '/\b(jenis risiko|jenis perubahan|jenis|positif|negatif)\b/u',
            'modules' => ['data_informasi', 'perubahan'],
            'label' => 'Jenis Risiko / Jenis Perubahan',
            'pilihan' => 'Positif (peluang), Negatif (ancaman)',
            'asal' => 'sama dengan aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Risiko Positif SPBE adalah peluang terjadinya suatu peristiwa yang akan meningkatkan keberhasilan terhadap pencapaian tujuan penerapan SPBE.',
            'artinya' => 'Positif berarti kejadian yang membantu tujuan, Negatif berarti kejadian yang menghambat.',
        ],
        'prioritas_penanganan' => [
            'match' => '/\bprioritas\b/u',
            'modules' => ['data_informasi', 'perubahan'],
            'label' => 'Prioritas Penanganan',
            'pilihan' => 'Prioritas Utama, Prioritas Medium, Prioritas Rendah',
            'asal' => 'dari Excel instansi',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Prioritas Risiko SPBE diurutkan berdasarkan besaran Risiko SPBE.',
            'artinya' => 'makin besar risikonya, makin utama penanganannya.',
        ],
        'keputusan' => [
            'match' => '/\bkeputusan\b/u',
            'modules' => ['data_informasi', 'perubahan'],
            'label' => 'Keputusan Penanganan',
            'pilihan' => 'Terima Risiko Berbekal Mitigasi, Terima Risiko Tanpa Mitigasi, Tolak Perubahan',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => 'Mitigasi risiko dilakukan dengan cara mengurangi level kemungkinan dan/atau level dampak dari Risiko SPBE.',
            'artinya' => 'jalankan sambil mengurangi risikonya, jalankan dan terima risikonya, atau tolak.',
        ],
        'kategori_perubahan' => [
            'match' => '/\b(kategori|mayor|minor)\b/u',
            'modules' => ['perubahan'],
            'label' => 'Kategori Perubahan',
            'pilihan' => 'Mayor, Minor',
            'asal' => 'dari Excel instansi',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran II Tabel 4',
            'kutipan' => 'Mayor: Layanan gagal beroperasi secara keseluruhan, sehingga Pengguna sama sekali tidak dapat mengakses layanan.',
            'artinya' => 'pedoman memakai Mayor dan Minor untuk besar kecilnya gangguan. Di aplikasi, Mayor berarti perubahan besar yang perlu keputusan pimpinan, Minor berarti perubahan kecil.',
            'catatan' => 'Belum ada aturan khusus untuk perubahan.',
        ],
        'status_perubahan' => [
            'match' => '/\bstatus\b/u',
            'modules' => ['perubahan'],
            'label' => 'Status Perubahan',
            'pilihan' => 'Diajukan, Ditinjau, Disetujui & Selesai, Ditolak, Dibatalkan',
            'asal' => 'dari Excel instansi',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 53 ayat (2)',
            'kutipan' => '… serangkaian proses perencanaan, analisis, pengembangan, implementasi, pemantauan dan evaluasi terhadap perubahan SPBE.',
            'artinya' => 'Perpres menyebut lima tahap. Status di aplikasi lebih sederhana: direncanakan, ditinjau, lalu dikerjakan atau ditolak.',
        ],
        // Manajemen Pengetahuan
        'jenis_pengetahuan' => [
            'match' => '/\b(jenis pengetahuan|jenis|eksplisit|implisit|tertulis)\b/u',
            'modules' => ['pengetahuan', 'keahlian', 'tanya'],
            'label' => 'Jenis Pengetahuan',
            'pilihan' => 'Dokumen tertulis, Pengalaman (belum tertulis)',
            'asal' => 'sama dengan aturan',
            'aturan' => 'Peraturan BRIN 2/2024, Pasal 3 ayat (1)',
            'kutipan' => 'Pengetahuan dikelompokkan menjadi 2 (dua) kategori terdiri atas: a. pengetahuan eksplisit; dan b. pengetahuan implisit.',
            'artinya' => 'ada pengetahuan yang sudah tertulis, dan ada yang masih di kepala orang.',
        ],
        'boleh_membaca' => [
            'match' => '/\b(boleh membaca|siapa yang boleh|umum|internal|publikasi)\b/u',
            'modules' => ['pengetahuan', 'keahlian', 'tanya'],
            'label' => 'Siapa yang Boleh Membaca',
            'pilihan' => 'diketik sendiri: Umum atau Internal',
            'asal' => 'isian bebas',
            'aturan' => 'Peraturan BRIN 2/2024, Lampiran III',
            'kutipan' => 'Publikasi untuk umum (masyarakat) atau terbatas untuk internal aparatur sipil negara …',
            'artinya' => 'tulis Umum bila boleh dibaca masyarakat, atau Internal bila hanya untuk pegawai.',
        ],
        'peran' => [
            'match' => '/\b(peran|mentor|kontributor|sme)\b/u',
            'modules' => ['pengetahuan', 'keahlian'],
            'label' => 'Peran (Peta Keahlian)',
            'pilihan' => 'Mentor / SME, Kontributor Utama, Kontributor',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Peraturan BRIN 2/2024, Lampiran III',
            'kutipan' => 'Kontributor atau nama pendukung yang memberikan kontribusi pada penulis dalam menyusun pengetahuan SPBE.',
            'artinya' => 'Mentor / SME adalah ahli yang jadi rujukan, Kontributor Utama adalah penulisnya, dan Kontributor adalah yang membantu penulis.',
        ],
        'risiko_km' => [
            'match' => '/\b(risiko km|risiko pengetahuan|risiko sisa)\b/u',
            'modules' => null,
            'label' => 'Risiko KM (hilangnya pengetahuan)',
            'pilihan' => 'Dampak 1–5, Kemungkinan 1–5, dan Tingkat Risiko Sisa',
            'asal' => 'sama dengan aturan',
            'aturan' => 'PermenPANRB 5/2020 tentang Pedoman Manajemen Risiko SPBE, Lampiran',
            'kutipan' => '1) Hampir Tidak Terjadi; 2) Jarang Terjadi; 3) Kadang-Kadang Terjadi; 4) Sering Terjadi; 5) Hampir Pasti Terjadi.',
            'artinya' => 'angka 1–5 mengikuti contoh 5 tingkat di pedoman. Risiko sisa adalah risiko yang masih tersisa setelah ditangani.',
            'catatan' => 'Risiko KM memakai 5 tingkat, Manajemen Risiko memakai 4. Keduanya dibolehkan, tetapi sebaiknya disamakan.',
        ],
        // Manajemen Layanan
        'kategori_tiket' => [
            'match' => '/\bkategori\b/u',
            'modules' => ['tiket', 'layanan'],
            'label' => 'Kategori Tiket',
            'pilihan' => '9 kategori, misalnya Gangguan Layanan, Laporan Bug, Akun & Hak Akses, Insiden Keamanan, Permintaan Data',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 54 ayat (3)',
            'kutipan' => '… pelayanan terhadap keluhan, gangguan, masalah, permintaan, dan perubahan Layanan SPBE …',
            'artinya' => 'Perpres menyebut lima jenis layanan pengguna. Sembilan kategori di aplikasi adalah rinciannya supaya mudah dipilih.',
        ],
        'prioritas_tiket' => [
            'match' => '/\b(prioritas|urgensi|dampak|p[1-4])\b/u',
            'modules' => ['tiket', 'layanan'],
            'label' => 'Dampak, Urgensi, dan Prioritas Tiket',
            'pilihan' => 'Dampak dan Urgensi: Rendah, Sedang, Tinggi, Kritis. Dari keduanya keluar prioritas P1 sampai P4',
            'asal' => 'belum sama dengan aturan',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran II',
            'kutipan' => '4) Kategori gangguan; 5) Urgensi dari gangguan; 6) Dampak dari gangguan; 7) Prioritas gangguan;',
            'artinya' => 'tiket harus mencatat kategori, urgensi, dampak, dan prioritas. Semuanya sudah ada di aplikasi.',
            'catatan' => 'Cara menghitungnya belum sama. Aplikasi memakai P1–P4, cara umum di helpdesk. Pedoman Komdigi memakai kode Pk, Pe, Pn dari kelas layanan (Kritis, Esensial, Normal). Batas waktu P1–P4 masih usulan; menurut aturan, batas waktu ditentukan pemilik layanan. Ini perlu diputuskan instansi.',
        ],
        'status_tiket' => [
            'match' => '/\bstatus\b/u',
            'modules' => ['tiket'],
            'label' => 'Status Tiket',
            'pilihan' => 'Baru, Diproses, Selesai, Ditutup',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran II',
            'kutipan' => 'Solusi yang telah terkonfirmasi menjadi dasar penutupan tiket gangguan',
            'artinya' => 'Selesai berarti petugas sudah memperbaiki. Ditutup berarti solusinya sudah dikonfirmasi pelapor.',
        ],
        'status_capaian' => [
            'match' => '/\b(status capaian|capaian|tercapai)\b/u',
            'modules' => ['layanan', 'tiket'],
            'label' => 'Status Capaian (evaluasi layanan)',
            'pilihan' => 'Tercapai, Tidak Tercapai, Perlu Perhatian',
            'asal' => 'diringkas dari aturan',
            'aturan' => 'Permenkomdigi 12/2026, Lampiran II',
            'kutipan' => 'pencapaian ketersediaan layanan dibandingkan dengan target ketersediaan …',
            'artinya' => 'ketersediaan nyata dibandingkan dengan targetnya. Perlu Perhatian berasal dari Excel instansi, untuk yang hampir tidak tercapai.',
        ],
        // Evaluasi Bukti Dukung
        'level_bukti' => [
            'match' => '/\b(level|merintis|membangun|berkembang|melembaga|unggul|kematangan)\b/u',
            'modules' => ['bukti'],
            'label' => 'Level yang diklaim',
            'pilihan' => 'Level 1 Merintis, 2 Membangun, 3 Berkembang, 4 Melembaga, 5 Unggul',
            'asal' => 'sama dengan aturan',
            'aturan' => 'PermenPANRB 8/2026 tentang Evaluasi Kinerja Pemerintah Digital, Lampiran',
            'kutipan' => 'Kurang (Merintis/Initiate) … Memuaskan (Unggul/Leading)',
            'artinya' => 'nama level dan rentang nilainya sama dengan aturan evaluasi.',
        ],
        'modul_bukti' => [
            'match' => '/\bmodul\b/u',
            'modules' => ['bukti'],
            'label' => 'Modul (unggah bukti dukung)',
            'pilihan' => 'Risiko, Keamanan Informasi, Data, Aset TIK, SDM, Pengetahuan, Perubahan, Layanan',
            'asal' => 'sama dengan aturan',
            'aturan' => 'Perpres 95/2018 tentang SPBE, Pasal 46 ayat (1)',
            'kutipan' => 'Manajemen SPBE meliputi: a. manajemen risiko; … h. manajemen Layanan SPBE.',
            'artinya' => 'delapan modul aplikasi sama persis dengan delapan manajemen di Perpres.',
        ],
    ];

    /** Pertanyaan umum "pilihan di formulir ada dasarnya?". */
    public const FORMS = "Ya, sebagian besar. Asal pilihan di formulir ada lima macam:\n"
        . "• Sama dengan aturan: misalnya level bukti dukung (Merintis sampai Unggul) dan jenis pengetahuan.\n"
        . "• Diringkas dari aturan: misalnya kategori risiko, dari 16 di pedoman menjadi 6.\n"
        . "• Dari Excel instansi: misalnya kategori dan status aset. Pilihannya sejalan dengan aturan.\n"
        . "• Standar internasional: kritikalitas aset, karena aturan Indonesia belum mengaturnya.\n"
        . "• Isian bebas: diketik sendiri, misalnya program kerja keamanan.\n\n"
        . "Yang belum sama dengan aturan: cara menghitung prioritas tiket (P1–P4). Pedoman khusus SDM dan Perubahan juga belum terbit.\n\n"
        . 'Tanyakan satu isian untuk melihat aturannya, misalnya "dasar hukum kategori aset".';

    /** @return array{id: string, answer: string, module: ?string}|null */
    public static function find(string $flat, ?string $pageKey): ?array
    {
        if (! preg_match(self::CUE, $flat) || preg_match(self::SKIP, $flat)) {
            return null;
        }

        $candidates = [];
        foreach (self::FIELDS as $id => $field) {
            if (! preg_match($field['match'], $flat)) {
                continue;
            }
            if ($field['modules'] === null || ($pageKey !== null && in_array($pageKey, $field['modules'], true))) {
                $candidates[$id] = $field;
            }
        }
        if ($candidates !== []) {
            $id = array_key_first($candidates);

            return ['id' => 'dasar_' . $id, 'answer' => self::fieldText($candidates[$id]), 'module' => $pageKey];
        }

        if (preg_match('/\b(pilihan|pilihannya|isian|isiannya|formulir|form|kolom)\b/u', $flat)) {
            return ['id' => 'dasar_formulir', 'answer' => self::FORMS, 'module' => $pageKey];
        }

        $module = self::PAGE_TO_MODULE[$pageKey] ?? $pageKey;
        if ($module !== null && isset(self::MODULES[$module])) {
            return ['id' => 'dasar_' . $module, 'answer' => self::moduleText(self::MODULES[$module]), 'module' => $module];
        }

        return null;
    }

    private static function moduleText(array $m): string
    {
        return "Dasar {$m['label']}:\n"
            . "{$m['aturan']}: \"{$m['kutipan']}\"\n"
            . "Artinya: {$m['artinya']}"
            . (isset($m['pendukung']) ? "\n\nAturan pendukung: {$m['pendukung']}" : '')
            . (isset($m['catatan']) ? "\n\nCatatan: {$m['catatan']}" : '');
    }

    private static function fieldText(array $f): string
    {
        return $f['label']
            . (isset($f['pilihan']) ? "\nPilihannya: {$f['pilihan']}." : '')
            . (isset($f['asal']) ? "\nAsal pilihan: {$f['asal']}." : '')
            . "\n\n{$f['aturan']}: \"{$f['kutipan']}\"\n"
            . "Artinya: {$f['artinya']}"
            . (isset($f['catatan']) ? "\n\nCatatan: {$f['catatan']}" : '');
    }
}
