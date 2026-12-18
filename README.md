# Rekayasa Interaksi (UX) - Top-up E-Wallet Mobile Banking

**Product Requirement Document (PRD)** · Proyek mata kuliah Rekayasa Interaksi (UX)

| | |
| --- | --- |
| **Nama Produk** | Fitur Top-up E-Wallet pada Aplikasi Mobile Banking |
| **Versi PRD** | 0.1 (draf) |
| **Penulis** | Firman Maulana Bhagaskara (202310370311355) |
| **Tanggal Pembuatan** | 23 November 2026 |
| **Riwayat versi** | [CHANGELOG.md](CHANGELOG.md) |

**Deskripsi Produk:** Purwarupa fitur top-up e-wallet dari rekening bank di aplikasi mobile banking (bank secara umum; data riset dari pengguna BCA, BNI, dan bank digital BCA) yang menampilkan saldo yang bisa digunakan, memperingatkan pengguna sebelum PIN, dan memberi kepastian status dana saat top-up gagal. Persona: Farrel Abimanyu, mahasiswa 19-22 tahun.

> Semua data pada purwarupa adalah simulasi (tanpa integrasi bank). Angka saldo minimal, biaya admin, dan biaya otomatis hanya contoh; aturan sebenarnya ditetapkan bank.

## Isi repositori
| Berkas / folder | Keterangan |
| --- | --- |
| `README.md` | PRD (dokumen ini) |
| `CHANGELOG.md` | Catatan perubahan antarversi |
| `prototype/index.html` | Purwarupa interaktif 8 layar (satu file HTML, tanpa dependensi) |
| `wireframe-8-layar/` | Wireframe mid-fidelity 8 layar (`screen-1.png` sampai `screen-8.png`) |
| `user-flow-topup.png`, `wireframe-topup.png` | Diagram alur pengguna dan wireframe awal 3 layar |
| `.github/workflows/deploy.yml` | Deployment otomatis folder `prototype/` ke GitHub Pages |
| `Code Project Laravel/PRDonly/` | Versi Laravel 13 + MySQL dari purwarupa (PHP, migration, seeder, controller, view Blade). Cara menjalankan ada di `Code Project Laravel/PRDonly/README.md` |
| `prdonly.sql` | Dump database MySQL (tabel `rekening`, `e_wallets`, `transaksi_topup` beserta data simulasi); dapat diimpor lewat phpMyAdmin/HeidiSQL sebagai alternatif `php artisan migrate --seed` |

## Demo dan Source Code
- Website versi HTML (GitHub Pages): https://firman2244.github.io/RekayasaInteraksi/
- Website versi Laravel + MySQL (InfinityFree): https://prdonly.infinityfree.me (riwayat transaksi dalam JSON: https://prdonly.infinityfree.me/transaksi)
- Source code purwarupa: [`prototype/index.html`](prototype/index.html).
- Versi Laravel + database MySQL: folder [`Code Project Laravel/PRDonly/`](Code%20Project%20Laravel/PRDonly/). Dijalankan lokal dengan Laragon (`composer install`, `php artisan migrate --seed`); langkah lengkap di [`Code Project Laravel/PRDonly/README.md`](Code%20Project%20Laravel/PRDonly/README.md). Dump database: [`prdonly.sql`](prdonly.sql). GitHub Pages hanya menampilkan versi HTML karena tidak dapat menjalankan PHP; versi Laravel dipublikasikan di InfinityFree.
- Jalankan lokal: buka `prototype/index.html` di browser (klik dua kali), atau gunakan ekstensi Live Server di VS Code.
- Alur utama: Beranda, Pilih E-Wallet, Input Nominal, Peringatan Nominal, Konfirmasi, PIN, Top-up Gagal, Coba Lagi, Berhasil.
- Cara mencoba: ketik `1215000` di kolom nominal lalu tekan Lanjut untuk melihat peringatan sebelum PIN. Tekan "Gunakan maksimal" lalu lanjut sampai PIN; dengan kotak centang simulasi aktif (default), top-up gagal satu kali bila nominal di atas Rp1.150.000, lalu "Coba lagi dengan nominal maksimal" menuju layar berhasil.

## Cakupan purwarupa saat ini
Tercakup: saldo yang bisa digunakan dan teks bantu (Fitur 1), peringatan sebelum PIN (Fitur 2), layar top-up gagal (Fitur 3), tombol "Gunakan maksimal" dan nominal rekomendasi (Fitur 4).
Belum tercakup: jalur BCA Virtual Account dan komponen informasi bersama (Fitur 5), layar Mutasi, dan Pusat Bantuan. Uji kebergunaan pada purwarupa ini belum dilakukan.

## 1. Objective

**Tujuan bisnis:** Mengurangi top-up gagal akibat nominal yang melebihi saldo yang bisa digunakan, serta mengurangi pengecekan mutasi dan aduan ke Layanan Pelanggan setelah top-up gagal, sehingga kepercayaan nasabah terhadap mobile banking meningkat.

**Tujuan produk:** Pengguna mengetahui nominal maksimal top-up tepat saat mengetik nominal, diperingatkan sebelum PIN bila nominal tidak bisa diproses, dan mendapat kepastian status dana (terpotong atau tidak) beserta langkah berikutnya bila top-up gagal.

## 2. Release

**Versi rilis:** V0.1, V0.2, V0.3, dan V1.0 (4 iterasi purwarupa dalam 1 minggu) [USULAN].

**Jadwal rilis:** Waktu pengerjaan 1 minggu, selesai Senin, 30 November 2026. V0.1 Selasa, 24 November (bahan progres di kelas pukul 08.00: PRD draf, Fitur 1 dan 2); V0.2 Kamis, 26 November (Fitur 3: layar top-up gagal); V0.3 Sabtu, 28 November (Fitur 4 dan 5, uji kebergunaan singkat); V1.0 Senin, 30 November (perbaikan dari uji dan versi final) [USULAN]. Urutan mengikuti prioritas Worksheet 8: kebutuhan Tinggi (R1, R2, R4, R5) dirilis lebih dulu.

**Fitur utama rilis:** Saldo yang bisa digunakan di halaman input nominal; peringatan sebelum PIN; layar gagal dengan status dana, penyebab, dan langkah berikutnya; pengisian nominal cepat; informasi yang konsisten di semua jalur top-up.

## 3. Features

### Fitur 1: Saldo yang Bisa Digunakan dan Teks Bantu (R1, R2 · Prioritas Tinggi)

- **Deskripsi:** Halaman input nominal menampilkan “Saldo yang bisa digunakan” (Total Saldo dikurangi saldo mengendap dan biaya admin) disertai penjelasan istilah saldo dengan bahasa awam.
- **Fungsionalitas:** Menghitung dan menampilkan saldo yang bisa digunakan saat halaman terbuka; teks bantu yang membedakan “Total Saldo” dan “Saldo yang bisa digunakan”; menampilkan saldo minimal dan biaya admin; tautan ke Pusat Bantuan untuk aturan saldo.
- **Kegunaan yang diharapkan:** Pengguna menentukan nominal maksimal tanpa menghitung dan tanpa pindah menu (U4, U5, U7; 5/5 responden Likert pernah mengetik nominal sama dengan Total Saldo).
- **Persyaratan Non-Fungsional terkait:** Nilai harus akurat dan sesuai saldo di sistem bank; bahasa awam tanpa istilah teknis; tetap terbaca jelas di layar ponsel.

### Fitur 2: Validasi Nominal Sebelum PIN (R4 · Prioritas Tinggi)

- **Deskripsi:** Nominal dibandingkan dengan saldo yang bisa digunakan sebelum layar PIN dibuka.
- **Fungsionalitas:** Bila nominal melebihi batas, tampil peringatan berbahasa awam yang menyebut nominal maksimal, dengan pilihan “Gunakan nominal maksimal” atau “Ubah nominal”; layar PIN tidak dibuka untuk nominal yang pasti gagal; validasi tetap diulang di sisi server saat transaksi diproses.
- **Kegunaan yang diharapkan:** Top-up tidak gagal setelah PIN. Pada contoh BNI Wondr (Worksheet 3), tombol “Lanjut” tetap aktif dan error baru muncul setelah PIN.
- **Persyaratan Non-Fungsional terkait:** Peringatan muncul seketika; nominal yang valid tidak boleh terblokir; validasi sisi server wajib sebagai pengaman.

### Fitur 3: Layar Top-up Gagal yang Informatif (R5 Tinggi, R6 Sedang, R7 Rendah)

- **Deskripsi:** Layar gagal memberi kepastian status dana, penyebab, dan langkah berikutnya.
- **Fungsionalitas:** Menampilkan status dana (terpotong atau tidak) dari pengecekan sistem bank; penyebab berbahasa awam; nominal maksimal yang diperbolehkan; tombol “Coba lagi dengan nominal maksimal” yang mempertahankan data tujuan; estimasi waktu penyelesaian dan langkah berikutnya; pintasan Cek Mutasi (sudah ada) dan Hubungi Layanan Pelanggan.
- **Kegunaan yang diharapkan:** Mengurangi cemas saldo terpotong (4 dari 8 responden cemas atau panik) dan kebutuhan mengecek mutasi berulang atau menebak nominal pengganti.
- **Persyaratan Non-Fungsional terkait:** Status dana terbaca langsung tanpa membuka mutasi; bila status belum dapat dipastikan, layar tidak menyatakan dana aman dan menampilkan status “sedang dicek” [USULAN]; status tidak hanya dibedakan dengan warna.

### Fitur 4: Pengisian Nominal Cepat (R3 · Prioritas Sedang)

- **Deskripsi:** Pintasan untuk mengisi nominal tanpa menghitung.
- **Fungsionalitas:** Tombol “Gunakan maksimal” yang mengisi nominal maksimal dengan satu ketukan, dan pilihan nominal rekomendasi.
- **Kegunaan yang diharapkan:** Mengisi nominal dengan cepat tanpa takut melebihi batas (diminta U5 dan U2; U1 membutuhkan informasi ini meski belum pernah gagal).
- **Persyaratan Non-Fungsional terkait:** Nominal rekomendasi tidak pernah melebihi batas yang diperbolehkan.

### Fitur 5: Konsistensi Informasi di Semua Jalur Top-up (R8 · Prioritas Sedang)

- **Deskripsi:** Komponen informasi saldo dan batas nominal yang sama dipakai di menu e-wallet dan BCA Virtual Account.
- **Fungsionalitas:** Satu komponen bersama untuk informasi saldo dan batas nominal; Pusat Bantuan memuat aturan saldo minimum dan biaya admin.
- **Kegunaan yang diharapkan:** Pengalaman yang konsisten di semua jalur top-up (jawaban responden berbeda: U3, U4, U7 melihat saldo, U5 dan U6 tidak).
- **Persyaratan Non-Fungsional terkait:** Konsistensi tampilan antarjalur; perbedaan antarjalur masih perlu diverifikasi langsung pada aplikasi.

## 4. User Flow and Design

**Alur pengguna:**

![Alur pengguna](user-flow-topup.png)

*Urutan: input nominal → validasi sebelum PIN → konfirmasi → PIN → proses. Nominal yang melebihi saldo yang bisa digunakan dialihkan ke peringatan; bila gagal setelah PIN, layar status dana tampil dan pengguna dapat mencoba lagi.*

**Desain Antarmuka Pengguna:**

**Wireframe atau Mockup:**

![Wireframe awal 3 layar](wireframe-topup.png)

*Angka pada wireframe hanya ilustrasi. Rp1.215.000 mengacu pada nominal di contoh BNI Wondr (Worksheet 3); saldo minimal Rp50.000 dan biaya admin Rp1.000 adalah contoh, aturan sebenarnya ditetapkan bank.*

## 5. Analytics

**Data yang akan dikumpulkan:** Hasil uji kebergunaan purwarupa: ketepatan jawaban tugas, waktu penyelesaian, jumlah ketukan, penilaian keyakinan dana (skala 1–5), dan catatan observasi; hasil uji skenario nominal (di bawah, tepat pada, dan di atas saldo yang bisa digunakan).

**Alat analitik yang digunakan:** Lembar pencatatan uji (spreadsheet), kuesioner skala 1–5, dan catatan observasi pada purwarupa interaktif [USULAN].

**Metrik yang diukur:** Target berikut adalah usulan yang perlu diuji, bukan hasil pengukuran:

- Minimal 4 dari 5 peserta uji menentukan nominal maksimal dengan benar dalam 10 detik (R1).
- Minimal 4 dari 5 peserta uji dapat menjelaskan perbedaan Total Saldo dan saldo yang bisa digunakan (R2).
- Nominal maksimal terisi dengan satu ketukan dan nominal rekomendasi tidak pernah melebihi batas (R3).
- Pengguna tidak sampai memasukkan PIN untuk nominal yang pasti gagal (R4).
- Minimal 4 dari 5 peserta uji menilai yakin uangnya aman (skala 1–5, nilai 4 atau lebih) pada layar gagal (R5).
- Coba ulang dengan maksimal 2 ketukan tanpa mengetik ulang tujuan top-up (R6).
- Informasi saldo dan batas nominal tampil sama di semua jalur top-up (R8).

## 6. Future Work

**Pekerjaan atau fitur masa depan:** Integrasi dengan sistem inti bank dan layanan e-wallet nyata; estimasi waktu penyelesaian sesuai kebijakan bank; notifikasi status top-up; penerapan pola yang sama pada transfer dan pembayaran lain; pengujian A/B; validasi aturan saldo mengendap dengan Product Owner serta tim Risk, Compliance, dan Keamanan bank.

**Alasan dan manfaatnya:** Saat ini di luar batasan purwarupa (data simulasi, tanpa integrasi bank); pengembangan lanjutan membawa fitur ke pengguna nyata dan berpotensi mengurangi aduan top-up gagal ke Layanan Pelanggan.

## Pemangku Kepentingan

**Daftar posisi berkepentingan dan peran masing-masing:** Perancang (Firman Maulana Bhagaskara): riset, requirement, arsitektur informasi, dan desain; Dosen Pengampu Mata Kuliah Rekayasa Interaksi (UX): membimbing dan menilai; Peserta uji (mahasiswa pengguna mobile banking, sekitar 5 orang): menguji purwarupa. Pemangku kepentingan produk (Worksheet 3 dan 8): Nasabah (Core User); Customer Service / Contact Center bank (Secondary User, diuntungkan oleh Fitur 3); Product Owner mobile banking serta tim Risk, Compliance, dan Keamanan (perlu dilibatkan untuk Fitur 1 dan 2).

**Keterangan keterlibatan:** Dosen terlibat melalui bimbingan dan penilaian worksheet; peserta uji dilibatkan setelah purwarupa selesai; pihak bank belum terlibat dalam tugas ini dan perlu dilibatkan bila fitur dikembangkan nyata.

## Risiko dan Kendala

**Risiko yang diperkirakan:** Saldo yang bisa digunakan tidak sesuai dengan sistem bank (mitigasi: ambil dari sistem inti dan validasi ulang di server); status dana ditampilkan aman padahal belum pasti (mitigasi: status “sedang dicek”); aturan saldo mengendap dan biaya admin berbeda antarbank atau produk (mitigasi: nilai dari konfigurasi bank, bukan tertulis tetap); halaman input menjadi padat (mitigasi: teks bantu ringkas dan uji kebergunaan).

**Kendala atau batasan yang ditemui:** Data riset berasal dari 8 mahasiswa sehingga belum dapat digeneralisasi; target UX adalah usulan yang belum diuji; perbedaan tampilan antarjalur (R8) belum diverifikasi pada aplikasi; estimasi waktu penyelesaian bergantung pada kebijakan bank; purwarupa tanpa integrasi bank; waktu pengerjaan hanya 1 minggu sehingga pengujian terbatas sekitar 5 peserta.

## Dokumentasi dan Referensi

**Daftar sumber daya, dokumentasi, atau referensi:** Worksheet 3 (User, Stakeholder, 5 asumsi; tangkapan layar BNI Wondr); Worksheet 5 (Interview Record U1–U8, Kuisioner_RI.xlsx, rekap Likert 5 responden); Worksheet 6 (Empathy Map dan Persona); Worksheet 7 (User Journey dan Moment of Truth); Worksheet 8 (Requirement R1–R8 dan User Stories); Worksheet 9 (Information Architecture).

## Peninjauan dan Persetujuan

**Nama Pemeriksa dan Tanggal Pemeriksaan:** ...................................................... , ....... / ....... / 2026

**Nama Penyetuju dan Tanggal Persetujuan:** ...................................................... , ....... / ....... / 2026

## Jadwal versi
| Versi | Tanggal rencana | Isi | Status |
| --- | --- | --- | --- |
| V0.1 | 24 Nov 2026 | PRD draf, Fitur 1 dan 2 | Selesai (23 Nov) |
| V0.2 | 26 Nov 2026 | Fitur 3 (layar top-up gagal) | Selesai (23 Nov), termasuk purwarupa HTML dan Fitur 4 |
| V0.3 | 28 Nov 2026 | Fitur 4 dan 5, uji kebergunaan singkat | Tersisa: Fitur 5 dan uji kebergunaan |
| V1.0 | 30 Nov 2026 | Perbaikan dan versi final | Belum dimulai |

Rincian perubahan ada di [CHANGELOG.md](CHANGELOG.md).
