<?php

namespace App\Support;

/**
 * Isi pop-out "Panduan AI" untuk tiga fitur AI. Dipisah dari tampilan supaya
 * mudah diperbarui saat cara kerja fitur berubah. 'who' menandai siapa yang
 * mengerjakan langkah: petugas, aturan (mesin aturan aplikasi), atau ai.
 */
class AiGuide
{
    /** @return array{title: string, intro: string, flow: array<int, array{who: string, text: string}>, steps: array<int, string>, example: string, faq: array<int, array{q: string, a: string}>}|null */
    public static function for(string $feature): ?array
    {
        return self::GUIDES[$feature] ?? null;
    }

    public const WHO = ['petugas' => 'Petugas', 'aturan' => 'Aturan', 'ai' => 'AI'];

    // Diringkas 1 Des 2026 (masukan: kurangi kata-kata). Semua pertanyaan
    // tanya jawab dipertahankan karena dipakai Asisten lewat AppHelp.
    private const GUIDES = [
        'bukti' => [
            'title' => 'Evaluasi Bukti Dukung',
            'intro' => 'Memeriksa PDF bukti dukung terhadap rubrik, lalu memberi nilai Level 1–5 dan daftar unsur yang kurang. Keputusan tetap di admin modul.',
            'flow' => [
                ['who' => 'petugas', 'text' => 'Unggah PDF, pilih modul dan level yang diklaim.'],
                ['who' => 'aturan', 'text' => 'Isi PDF dicocokkan dengan kata kunci rubrik. PDF hasil scan tidak bisa dinilai.'],
                ['who' => 'aturan', 'text' => 'Nilai adalah level tertinggi yang semua unsurnya ditemukan, misalnya Level 2 dengan 6 dari 7 unsur.'],
                ['who' => 'aturan', 'text' => 'Nomor, tanggal, NIP, dan tanda tangan elektronik ikut dicek.'],
                ['who' => 'ai', 'text' => 'AI menulis ringkasan satu kalimat. AI tidak mengubah nilai.'],
                ['who' => 'petugas', 'text' => 'Admin modul memutuskan: Diterima, Perlu perbaikan, atau Ditolak.'],
            ],
            'steps' => [
                'Klik Unggah, lalu pilih modul dan level yang diklaim.',
                'Pilih PDF (maksimal 10 MB), lalu klik Unggah & Nilai.',
                'Baca Klaim, Nilai, Unsur, dan daftar "Belum ada".',
                'Ketuk Asal nilai untuk melihat unsur yang ditemukan beserta halamannya.',
                'Admin modul memilih keputusan, lalu klik Simpan.',
            ],
            'example' => 'Pedoman yang mengklaim Level 3 tetapi belum memuat matriks mitigasi mendapat Level 2, 6 dari 7 unsur.',
            'faq' => [
                ['q' => 'Apakah isi dokumen dikirim ke internet?', 'a' => 'Tidak. PDF dan AI diproses di server sendiri, dan berkasnya hanya bisa dibuka pengguna yang sudah masuk.'],
                ['q' => 'Apakah nilai ini sama dengan nilai evaluasi resmi?', 'a' => 'Skalanya sama (Level 1–5), tetapi ini hanya pencocokan kata kunci. Nilai resmi tetap dari asesor.'],
                ['q' => 'Kenapa tidak ada persen?', 'a' => 'Aturan evaluasi Pemerintah Digital memakai Level 1–5, bukan persen.'],
                ['q' => 'Kenapa hasilnya bisa berbeda dengan penilaian manual?', 'a' => 'Sistem mencari kata kunci, jadi istilah lain bisa terlewat. Admin tetap perlu membaca dokumennya.'],
                ['q' => 'Bagaimana dengan PDF hasil scan atau cap basah?', 'a' => 'Belum bisa dibaca. Minta PDF asli dari aplikasi pembuatnya.'],
                ['q' => 'Apa arti "TTE tertanam" yang tidak dicentang?', 'a' => 'Dokumen menyebut tanda tangan elektronik, tetapi berkasnya tidak membawanya. Minta berkas asli dari sistem TTE.'],
                ['q' => 'Bagaimana kalau AI sedang tidak aktif?', 'a' => 'Nilai, unsur, dan keabsahan tetap keluar. Hanya ringkasan AI yang tidak muncul.'],
                ['q' => 'Siapa yang boleh memutuskan?', 'a' => 'Hanya admin modul yang bersangkutan.'],
            ],
        ],

        'tanya' => [
            'title' => 'Tanya Dokumen',
            'intro' => 'Menjawab pertanyaan dari isi SOP dan dokumen di Manajemen Pengetahuan, lengkap dengan sumber dan halamannya.',
            'flow' => [
                ['who' => 'petugas', 'text' => 'PDF diunggah di tab Aset Pengetahuan.'],
                ['who' => 'aturan', 'text' => 'Teks setiap halaman dipotong-potong supaya mudah dicari.'],
                ['who' => 'ai', 'text' => 'AI mencari potongan yang maknanya paling mirip dengan pertanyaan.'],
                ['who' => 'aturan', 'text' => 'Kalau tidak ada yang cukup mirip, jawabannya "tidak ditemukan".'],
                ['who' => 'ai', 'text' => 'AI menyusun jawaban hanya dari potongan itu.'],
                ['who' => 'petugas', 'text' => 'Jawaban tampil bersama sumber, halaman, dan tombol Buka PDF.'],
            ],
            'steps' => [
                'Buka Manajemen Pengetahuan, tab Tanya Dokumen.',
                'Ketik pertanyaan dengan bahasa sehari-hari, lalu klik Tanya.',
                'Cek daftar Sumber. Klik Buka PDF untuk melihat halamannya.',
                'Kalau kurang tepat, sebut nama SOP atau OPD-nya.',
            ],
            'example' => 'Contoh: "Website disusupi iklan judi, apa yang harus dilakukan?"',
            'faq' => [
                ['q' => 'Apakah AI bisa mengarang jawaban?', 'a' => 'AI hanya menjawab dari potongan dokumen yang ditemukan. Untuk keputusan penting, cek sumbernya.'],
                ['q' => 'Berapa banyak dokumen yang bisa ditampung?', 'a' => 'Ribuan dokumen, dan jawaban tetap cepat.'],
                ['q' => 'Dokumen apa yang tidak bisa ditanya?', 'a' => 'PDF hasil scan tanpa teks, dan aset yang hanya berupa tautan.'],
                ['q' => 'Apakah semua dokumen bisa ditanya semua pengguna?', 'a' => 'Saat ini ya, jadi jangan unggah dokumen rahasia.'],
                ['q' => 'Bagaimana kalau AI sedang tidak aktif?', 'a' => 'Pencarian tetap jalan dan menampilkan potongan dokumen, tanpa jawaban ringkas.'],
                ['q' => 'Apakah pertanyaan dan dokumen dikirim ke internet?', 'a' => 'Tidak. AI berjalan di server sendiri, dan setiap jawaban dicatat.'],
            ],
        ],

        'triase' => [
            'title' => 'Analisis AI Tiket Helpdesk',
            'intro' => 'Membantu memilah tiket: kategori, prioritas P1–P4, langkah awal, dan draf balasan. Prioritas dihitung aturan, bukan AI.',
            'flow' => [
                ['who' => 'petugas', 'text' => 'Isi layanan, pemohon, dan laporannya, lalu klik Analisis AI.'],
                ['who' => 'aturan', 'text' => 'Kategori diambil dari kata kunci, misalnya "judi online" menjadi Insiden Keamanan.'],
                ['who' => 'ai', 'text' => 'Kalau kata kuncinya kurang jelas, AI membantu memilih kategori.'],
                ['who' => 'aturan', 'text' => 'Prioritas P1–P4 dari tabel dampak × urgensi, lengkap dengan target waktu.'],
                ['who' => 'ai', 'text' => 'AI menulis kalimat pembuka draf balasan.'],
                ['who' => 'petugas', 'text' => 'Petugas memeriksa, mengubah bila perlu, lalu menyimpan.'],
            ],
            'steps' => [
                'Buka Manajemen Layanan, tab Tiket Helpdesk, lalu klik Tiket Baru.',
                'Pilih layanan dan tulis laporannya: apa yang terjadi, sejak kapan, siapa yang terdampak.',
                'Klik Analisis AI, lalu baca alasan di bawah prioritas.',
                'Ubah isian bila perlu, lalu klik Simpan.',
            ],
            'example' => '"Website resmi berisi iklan judi sejak pagi" menjadi Insiden Keamanan, P1. "Minta akun untuk pegawai pindahan" menjadi Akun & Hak Akses, P4.',
            'faq' => [
                ['q' => 'Apakah AI yang menentukan prioritas?', 'a' => 'Tidak. Prioritas dihitung dari tabel dampak × urgensi.'],
                ['q' => 'Kenapa tiket ini menjadi P1?', 'a' => 'Lihat alasan di bawah prioritas. Biasanya karena kategorinya berdampak tinggi, banyak orang terdampak, atau asetnya kritis.'],
                ['q' => 'Bolehkah hasil analisis diubah?', 'a' => 'Boleh. Semua isian bisa diubah sebelum disimpan.'],
                ['q' => 'Bagaimana kalau AI sedang tidak aktif?', 'a' => 'Kategori dan prioritas tetap keluar. Draf balasan memakai templat.'],
                ['q' => 'Apakah isi tiket dikirim ke luar?', 'a' => 'Tidak. Analisis berjalan di server sendiri, dan hasil AI dicatat.'],
            ],
        ],
    ];
}
