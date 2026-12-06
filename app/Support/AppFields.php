<?php

namespace App\Support;

/**
 * Kamus isian formulir untuk Asisten: arti tiap kolom, contoh, dan pilihannya,
 * dengan bahasa sederhana (masukan pengguna 29 Nov 2026: "semua hal yang
 * membingungkan karyawan Kominfo, AI harus bisa menjawab dan mengarahkan").
 *
 * Label disalin dari formulir (resources/views/livewire/**\/*-form-modal).
 * 'modules' = halaman tempat kolom itu muncul (kunci GuidesConversation::PAGES);
 * kolom yang sama di beberapa modul boleh punya entri umum dan entri khusus.
 * Bila label di formulir diubah, ubah juga di sini.
 */
class AppFields
{
    public const ENTRIES = [
        // ---------- Aset ----------
        ['label' => 'Kategori', 'modules' => ['aset'], 'aliases' => ['kategori aset'],
            'text' => 'Jenis besar aset. Pilihannya: Perangkat Keras, Perangkat Lunak, Data & Informasi, Sarana Pendukung, serta SDM & Pihak Ketiga.'],
        ['label' => 'Kerahasiaan, Integritas, dan Ketersediaan', 'modules' => ['aset'], 'aliases' => ['kerahasiaan', 'integritas', 'ketersediaan', 'cia', 'penilaian cia', 'nilai 1-5', 'nilai 1 5'],
            'text' => "Tiga nilai dari 1 sampai 5 untuk menilai seberapa penting aset:\n• Kerahasiaan: seberapa rahasia isinya (5 = sangat rahasia).\n• Integritas: seberapa harus benar dan tidak boleh diubah sembarangan.\n• Ketersediaan: seberapa harus selalu bisa dipakai.\n\nNilai tertinggi menentukan kritikalitas: 5 Kritis, 4 Tinggi, 3 Sedang, 1–2 Rendah."],
        ['label' => 'Kritikalitas', 'modules' => ['aset'], 'aliases' => ['kritikalitas aset'],
            'text' => 'Seberapa penting aset. Terisi otomatis dari nilai tertinggi Kerahasiaan, Integritas, dan Ketersediaan. Aset Tinggi atau Kritis membuat risikonya naik satu tingkat dan tiketnya didahulukan.'],
        ['label' => 'Nama Aset', 'modules' => ['aset'], 'aliases' => [],
            'text' => 'Nama yang mudah dikenali semua orang. Contoh: Server Basis Data Terpusat, Laptop Bidang Humas.'],
        ['label' => 'Jenis Aset', 'modules' => ['aset'], 'aliases' => ['sub klasifikasi', 'sub klasifikasi aset'],
            'text' => 'Jenis yang lebih rinci dari Kategori. Contoh: Komputer, Server, Website, Aplikasi. Boleh dipilih dari saran atau diketik sendiri.'],
        ['label' => 'Pemilik Aset', 'modules' => ['aset'], 'aliases' => ['pemilik'],
            'text' => 'Unit yang bertanggung jawab atas aset itu. Contoh: Bidang Humas, Bidang Aplikasi Informatika.'],
        ['label' => 'Lokasi', 'modules' => ['aset'], 'aliases' => [],
            'text' => 'Tempat aset berada. Contoh: Ruang Server Lantai 2, atau alamat web untuk aplikasi.'],
        ['label' => 'Tahun Referensi', 'modules' => ['aset'], 'aliases' => [],
            'text' => 'Tahun pencatatan aset, misalnya tahun inventarisasi. Boleh dikosongkan; letaknya di Isian lain.'],

        // ---------- Risiko ----------
        ['label' => 'Judul Risiko', 'modules' => ['risiko'], 'aliases' => [],
            'text' => 'Kalimat singkat tentang hal buruk yang mungkin terjadi. Contoh: Website disusupi iklan judi.'],
        ['label' => 'Kategori Risiko', 'modules' => ['risiko'], 'aliases' => ['kategori'],
            'text' => 'Kelompok risikonya. Pilihannya: Operasional, Teknis, Sumber Daya Manusia, Pihak Ketiga, Kepatuhan & Legal, dan Bencana Alam.'],
        ['label' => 'Sumber Ancaman', 'modules' => ['risiko'], 'aliases' => ['ancaman'],
            'text' => 'Apa atau siapa penyebabnya. Contoh: peretas, virus dari flashdisk, banjir, listrik padam.'],
        ['label' => 'Kerentanan', 'modules' => ['risiko'], 'aliases' => ['titik lemah'],
            'text' => 'Titik lemah yang membuat ancaman bisa terjadi. Contoh: plugin website belum diperbarui, antivirus belum dipasang.'],
        ['label' => 'Kemungkinan dan Dampak', 'modules' => ['risiko'], 'aliases' => ['kemungkinan', 'dampak', 'likelihood', 'impact'],
            'text' => "Kemungkinan: seberapa mungkin terjadi. Dampak: seberapa parah akibatnya kalau terjadi. Pilihannya Rendah, Sedang, Tinggi, Kritis.\n\nLevel risiko = Kemungkinan × Dampak (Rendah 1 sampai Kritis 4). Hasil 9 ke atas Kritis, 6–8 Tinggi, 3–5 Sedang, di bawahnya Rendah."],
        ['label' => 'Level Risiko', 'modules' => ['risiko'], 'aliases' => ['level risiko', 'risiko level', 'besar risiko', 'tingkat risiko'],
            'text' => "Besar risiko, dihitung otomatis saat disimpan: Kemungkinan × Dampak (Rendah 1, Sedang 2, Tinggi 3, Kritis 4). Hasil 9 ke atas Kritis, 6–8 Tinggi, 3–5 Sedang, di bawahnya Rendah.\n\nLevel naik satu tingkat bila asetnya penting (Tinggi atau Kritis), dan naik lagi bila orang yang mengurusnya juga berisiko besar di Manajemen SDM."],
        ['label' => 'Pemilik Risiko', 'modules' => ['risiko'], 'aliases' => [],
            'text' => 'Pejabat yang bertanggung jawab memastikan risiko ditangani. Contoh: Kepala Bidang Aplikasi Informatika.'],
        ['label' => 'Strategi Penanganan', 'modules' => ['risiko'], 'aliases' => ['strategi', 'mitigasi'],
            'text' => "Cara menangani risiko:\n• Mitigasi: dikurangi, misalnya memasang antivirus.\n• Diterima: dibiarkan karena kecil atau biayanya terlalu besar.\n• Dialihkan: diserahkan ke pihak lain, misalnya vendor atau asuransi.\n• Dihindari: kegiatan penyebabnya dihentikan."],
        ['label' => 'Status', 'modules' => ['risiko'], 'aliases' => ['status risiko'],
            'text' => 'Tahap penanganan risiko: Terbuka, Dalam Penanganan, Pemantauan, atau Selesai.'],
        ['label' => 'Tanggal Identifikasi dan Tinjauan Berikutnya', 'modules' => ['risiko'], 'aliases' => ['tanggal identifikasi', 'tinjauan berikutnya'],
            'text' => 'Tanggal Identifikasi: kapan risiko ditemukan. Tinjauan Berikutnya: kapan risiko perlu dicek lagi. Keduanya ada di Isian lain.'],

        // ---------- Perubahan ----------
        ['label' => 'Usulan Perubahan', 'modules' => ['perubahan'], 'aliases' => [],
            'text' => 'Apa yang mau diubah. Contoh: Perbarui CMS website ke versi terbaru.'],
        ['label' => 'Jenis Perubahan', 'modules' => ['perubahan'], 'aliases' => ['positif', 'negatif', 'positif atau negatif'],
            'text' => 'Positif (peluang) bila perubahan membawa manfaat baru, misalnya fitur baru. Negatif (ancaman) bila perubahan dilakukan untuk mencegah atau memperbaiki masalah.'],
        ['label' => 'Kategori Perubahan', 'modules' => ['perubahan'], 'aliases' => ['mayor', 'minor', 'mayor atau minor', 'kategori'],
            'text' => 'Mayor: perubahan besar yang berdampak luas dan perlu diputuskan pimpinan. Minor: perubahan kecil yang dampaknya terbatas.'],
        ['label' => 'Prioritas', 'modules' => ['perubahan', 'data_informasi'], 'aliases' => ['prioritas pelaksanaan', 'prioritas penanganan'],
            'text' => 'Seberapa mendesak dikerjakan, misalnya Tinggi, Sedang, atau Rendah.'],

        // ---------- Data & Informasi ----------
        ['label' => 'Kejadian atau Ancaman pada Data', 'modules' => ['data_informasi'], 'aliases' => ['kejadian', 'ancaman pada data'],
            'text' => 'Masalah atau ancaman pada data. Contoh: data di website diubah oleh orang yang tidak berhak.'],
        ['label' => 'Jenis Risiko', 'modules' => ['data_informasi'], 'aliases' => ['positif', 'negatif'],
            'text' => 'Positif (peluang) bila kejadiannya membawa manfaat, Negatif (ancaman) bila merugikan. Kebanyakan catatan di sini Negatif.'],
        ['label' => 'Kategori Aset Data', 'modules' => ['data_informasi'], 'aliases' => ['kategori data', 'kategori'],
            'text' => 'Jenis data yang terkena. Contoh: data kependudukan, data kepegawaian, data publik.'],

        // ---------- Umum (beberapa modul) ----------
        ['label' => 'Tingkat Risiko', 'modules' => ['perubahan', 'data_informasi', 'sdm'], 'aliases' => ['level risiko inheren', 'risiko inheren', 'inheren'],
            'text' => 'Seberapa berbahaya sebelum ditangani: Rendah, Sedang, Tinggi, atau Kritis.'],
        ['label' => 'Keputusan', 'modules' => ['perubahan', 'data_informasi'], 'aliases' => ['keputusan penanganan'],
            'text' => 'Keputusan atas catatan ini. Contoh: disetujui, ditunda, ditolak. Letaknya di Isian lain.'],
        ['label' => 'Target Waktu', 'modules' => ['perubahan', 'data_informasi', 'sdm'], 'aliases' => ['target implementasi', 'target waktu'],
            'text' => 'Tanggal paling lambat pekerjaan ini selesai.'],
        ['label' => 'Status', 'modules' => ['perubahan', 'data_informasi', 'sdm', 'aset', 'layanan'], 'aliases' => [],
            'text' => 'Tahap pekerjaan saat ini. Contoh: diajukan, diproses, selesai (untuk aset dan layanan: aktif atau tidak aktif). Pilih dari saran yang muncul atau ketik sendiri.'],
        ['label' => 'Penanggung Jawab', 'modules' => ['perubahan', 'data_informasi', 'sdm', 'keamanan', 'pengetahuan'], 'aliases' => ['pic'],
            'text' => 'Nama orang atau unit yang mengerjakan. Contoh: Tim TIK, Bidang Aplikasi Informatika.'],
        ['label' => 'Aset Terkait', 'modules' => ['risiko', 'perubahan', 'data_informasi', 'keamanan', 'pengetahuan'], 'aliases' => [],
            'text' => 'Aset yang terkena atau dibahas. Memilih aset membuat catatan ini muncul di Riwayat Terkait aset itu dan tersambung ke modul lain. Untuk risiko, aset yang penting juga menaikkan levelnya.'],
        ['label' => 'Pegawai', 'modules' => ['aset', 'risiko', 'perubahan', 'data_informasi', 'sdm', 'keamanan', 'layanan', 'pengetahuan'], 'aliases' => ['kode personil', 'kode personel', 'personil'],
            'text' => 'Orang atau pihak ketiga yang mengurus data ini. Pilih namanya dari daftar. Orang yang sama di modul lain membuat datanya tersambung. Kalau tidak ada, biarkan Tidak terkait pegawai. Letaknya di Isian lain.'],
        ['label' => 'Kolom Tambahan', 'modules' => ['aset', 'risiko', 'perubahan', 'data_informasi', 'sdm', 'layanan', 'pengetahuan'], 'aliases' => ['tambah kolom'],
            'text' => 'Tempat isian lain yang tidak ada kolomnya, misalnya rencana mitigasi. Buka Isian lain, klik Tambah Kolom, lalu isi nama dan nilainya.'],
        ['label' => 'Isian lain', 'modules' => ['aset', 'risiko', 'perubahan', 'data_informasi', 'sdm', 'keamanan', 'layanan', 'pengetahuan', 'tiket'], 'aliases' => ['isian lain', 'opsional'],
            'text' => 'Bagian terlipat di bawah formulir, berisi isian yang jarang dipakai seperti Pegawai dan Kolom Tambahan. Klik tulisannya untuk membuka. Boleh dikosongkan.'],

        // ---------- SDM ----------
        ['label' => 'Pegawai atau Pihak Ketiga', 'modules' => ['sdm'], 'aliases' => ['pegawai', 'pihak ketiga'],
            'text' => 'Nama pegawai atau vendor yang dicatat risikonya. Contoh: Admin server tunggal, PT Vendor Website.'],
        ['label' => 'Kategori', 'modules' => ['sdm'], 'aliases' => ['kategori sdm'],
            'text' => 'Jenis risiko orangnya. Contoh: ketergantungan pada satu orang, kompetensi kurang, vendor.'],
        ['label' => 'Ancaman', 'modules' => ['sdm'], 'aliases' => [],
            'text' => 'Apa bahayanya. Contoh: hanya satu orang yang bisa menjalankan server, jadi layanan berhenti kalau ia pindah.'],

        // ---------- Keamanan Informasi ----------
        ['label' => 'Program Kerja dan Kegiatan', 'modules' => ['keamanan'], 'aliases' => ['program kerja', 'kegiatan'],
            'text' => 'Program Kerja: rencana besar, misalnya Pelatihan kesadaran keamanan. Kegiatan: langkah yang dilakukan, misalnya Pelatihan phishing untuk semua pegawai.'],
        ['label' => 'Target & Realisasi Tahunan', 'modules' => ['keamanan'], 'aliases' => ['target', 'realisasi', 'target dan realisasi'],
            'text' => 'Target tiap tahun dan hasil yang tercapai. Contoh: tahun 2026 target 4 pelatihan, realisasi 3.'],

        // ---------- Layanan dan tiket ----------
        ['label' => 'Pengelola Layanan dan Pengelola Teknis', 'modules' => ['layanan'], 'aliases' => ['pengelola layanan', 'pengelola teknis'],
            'text' => 'Pengelola Layanan: unit pemilik layanan. Pengelola Teknis: tim yang menjalankan sisi teknisnya, misalnya Bidang Aplikasi Informatika.'],
        ['label' => 'Cara Akses dan Waktu Pelayanan', 'modules' => ['layanan'], 'aliases' => ['cara akses', 'waktu pelayanan'],
            'text' => 'Cara Akses: alamat web atau aplikasinya. Waktu Pelayanan: jam layanan, misalnya 24 jam atau Senin–Jumat 08.00–16.00.'],
        ['label' => 'Target Ketersediaan', 'modules' => ['layanan'], 'aliases' => ['sla', 'uptime', 'ketersediaan tercapai'],
            'text' => 'Persen waktu layanan harus bisa dipakai, misalnya 99%. Ketersediaan Tercapai di evaluasi layanan adalah hasil nyatanya.'],
        ['label' => 'Aset TIK Terkait', 'modules' => ['layanan'], 'aliases' => [],
            'text' => 'Aset yang dipakai layanan ini, boleh lebih dari satu. Kalau salah satu aset kena risiko besar, tiket untuk layanan ini dibuat otomatis.'],
        ['label' => 'Isi Permintaan / Gangguan', 'modules' => ['tiket'], 'aliases' => ['isi permintaan', 'isi tiket'],
            'text' => 'Tulis masalahnya seperti bercerita: apa yang terjadi, sejak kapan, siapa yang terdampak. Lalu klik Analisis AI untuk saran kategori dan prioritas.'],
        ['label' => 'Dampak dan Urgensi', 'modules' => ['tiket'], 'aliases' => ['urgensi', 'dampak'],
            'text' => 'Dampak: seberapa luas akibatnya (satu orang atau seluruh kantor). Urgensi: seberapa cepat harus ditangani. Keduanya menentukan prioritas P1 sampai P4. Analisis AI bisa mengisinya.'],
        ['label' => 'Kategori', 'modules' => ['tiket'], 'aliases' => ['kategori tiket'],
            'text' => 'Jenis tiket: Gangguan Layanan, Laporan Bug Aplikasi, Permintaan Integrasi / API, Akun & Hak Akses, Server, Hosting & Jaringan, Insiden Keamanan, Permintaan Data, Permintaan Fitur, atau Pertanyaan / Lainnya. Boleh dibiarkan "Otomatis saat disimpan".'],
        ['label' => 'Draf Balasan untuk Pemohon', 'modules' => ['tiket'], 'aliases' => ['draf balasan', 'balasan'],
            'text' => 'Contoh balasan untuk pelapor. Terisi saat Analisis AI diklik; petugas boleh mengubahnya sebelum dikirim.'],
        ['label' => 'Status Tiket', 'modules' => ['tiket'], 'aliases' => ['status'],
            'text' => 'Tahap tiket: Baru, Diproses, Selesai, atau Ditutup.'],
        ['label' => 'Solusi / Tindakan Operasional', 'modules' => ['tiket'], 'aliases' => ['solusi', 'tindakan operasional'],
            'text' => 'Apa yang sudah dilakukan untuk menyelesaikan tiket. Isi saat tiket selesai.'],
        ['label' => 'Rata-rata Waktu Pemulihan', 'modules' => ['layanan'], 'aliases' => ['mttr', 'waktu pemulihan', 'status capaian', 'total gangguan'],
            'text' => 'Di evaluasi layanan: rata-rata lama layanan pulih setelah gangguan (istilah asingnya MTTR). Status Capaian: Tercapai, Tidak Tercapai, atau Perlu Perhatian. Total Gangguan: jumlah gangguan bulan itu.'],

        // ---------- Pengetahuan ----------
        ['label' => 'Jenis Pengetahuan', 'modules' => ['pengetahuan'], 'aliases' => ['tacit', 'explicit', 'eksplisit', 'implisit'],
            'text' => 'Dokumen tertulis: sudah tertulis, misalnya SOP. Pengalaman (belum tertulis): masih di kepala orang, misalnya cara memperbaiki server yang hanya diketahui satu pegawai.'],
        ['label' => 'Lampiran PDF', 'modules' => ['pengetahuan'], 'aliases' => ['pdf', 'lampiran'],
            'text' => 'Berkas PDF dokumennya. Setelah diunggah, isinya bisa ditanya di Tanya Dokumen dan dipakai Asisten.'],
        ['label' => 'Siapa yang Boleh Membaca', 'modules' => ['pengetahuan'], 'aliases' => ['tingkat aksesibilitas', 'akses'],
            'text' => 'Siapa saja yang boleh membuka dokumen ini, misalnya semua pegawai atau hanya bidang tertentu.'],
        ['label' => 'Peran', 'modules' => ['pengetahuan'], 'aliases' => ['mentor', 'sme', 'kontributor'],
            'text' => 'Di Peta Keahlian: Mentor / SME (ahli yang jadi rujukan), Kontributor Utama, atau Kontributor.'],
        ['label' => 'Risiko KM', 'modules' => ['pengetahuan'], 'aliases' => ['risiko km', 'risiko sisa', 'tingkat risiko sisa', 'akar penyebab', 'area dampak'],
            'text' => 'Risiko hilangnya pengetahuan, misalnya SOP hanya dipahami satu orang. Isinya: pernyataan risiko, akar penyebab, dampak dan kemungkinan (1–5), rencana mitigasi, dan tingkat risiko sisa (yang masih tersisa setelah ditangani).'],

        // ---------- Bukti dukung ----------
        ['label' => 'Level yang diklaim', 'modules' => ['bukti'], 'aliases' => ['klaim', 'level klaim'],
            'text' => 'Level yang menurut pengirim sudah dicapai dokumen itu (1–5). Sistem lalu memeriksa apakah syarat level itu ada di PDF.'],
        ['label' => 'OPD / unit kerja pengirim', 'modules' => ['bukti'], 'aliases' => ['opd', 'unit kerja'],
            'text' => 'Unit yang mengirim dokumen. Boleh dikosongkan.'],
    ];

    /**
     * Entri yang cocok dengan pertanyaan. Kolom yang sama di beberapa modul
     * dipilih menurut modul di pertanyaan atau halaman yang sedang dibuka.
     *
     * @return array{label: string, modules: array, aliases: array, text: string}|null
     */
    public static function find(string $flat, array|string|null $moduleKey): ?array
    {
        // Bobot modul: halaman yang sedang dibuka (urutan pertama) paling kuat.
        $weights = [];
        foreach ((array) $moduleKey as $i => $m) {
            if ($m !== null) {
                $weights[$m] ??= 100 - $i * 40;
            }
        }
        $best = null;
        $bestLen = 0;
        foreach (self::ENTRIES as $entry) {
            foreach (array_merge([$entry['label']], $entry['aliases']) as $name) {
                $name = mb_strtolower(str_replace(['&', '/'], ['dan', ' '], $name));
                $name = trim(preg_replace('/\s+/u', ' ', preg_replace('/\(.*?\)/u', '', $name)));
                if ($name === '' || ! preg_match('/(?<![\p{L}\p{N}])' . preg_quote($name, '/') . '(?![\p{L}\p{N}])/u', $flat)) {
                    continue;
                }
                // Lebih panjang = lebih spesifik; modul yang cocok menang atas yang tidak.
                $score = mb_strlen($name) + max([0, ...array_map(fn ($m) => $weights[$m] ?? 0, $entry['modules'])]);
                if ($score > $bestLen) {
                    [$best, $bestLen] = [$entry, $score];
                }
            }
        }

        return $best;
    }

    /** Semua isian satu modul, untuk "formulir risiko isinya apa saja?". */
    public static function forModule(string $moduleKey): array
    {
        $rows = array_values(array_filter(self::ENTRIES, fn ($e) => in_array($moduleKey, $e['modules'], true)));
        // Isian khas modul dulu (mis. Kejadian, Jenis Risiko), isian umum (Status, Penanggung Jawab) belakangan.
        usort($rows, fn ($a, $b) => count($a['modules']) <=> count($b['modules']));

        return $rows;
    }
}
