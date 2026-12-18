# Top-up E-Wallet (PRD only) - versi Laravel

Versi Laravel dari purwarupa `prototype/index.html` (PRD only). Tampilan dan alur sama dengan purwarupa HTML; bedanya, data rekening, daftar e-wallet, dan riwayat transaksi disimpan di database MySQL, dan top-up diproses di server.

> Semua data adalah simulasi (tanpa integrasi bank). Saldo minimal dan biaya admin hanya contoh.

## Teknologi
- Laravel 13 (PHP 8.3)
- MySQL (Laragon)
- Blade, CSS dan JavaScript murni (tanpa Vite/NPM)

## Struktur yang ditambahkan
| Berkas | Isi |
| --- | --- |
| `database/migrations/2026_12_18_000001_create_rekening_table.php` | Tabel `rekening`: total saldo, saldo minimal, biaya admin |
| `database/migrations/2026_12_18_000002_create_e_wallets_table.php` | Tabel `e_wallets`: daftar e-wallet tujuan |
| `database/migrations/2026_12_18_000003_create_transaksi_topup_table.php` | Tabel `transaksi_topup`: riwayat top-up, status, status dana |
| `database/seeders/DatabaseSeeder.php` | Data simulasi: saldo Rp1.265.000, saldo minimal Rp50.000, biaya admin Rp1.000; GoPay, OVO, DANA, ShopeePay |
| `app/Models/Rekening.php`, `EWallet.php`, `TransaksiTopup.php` | Model Eloquent; `saldoBisaDigunakan()` = total saldo - saldo minimal - biaya admin |
| `app/Http/Controllers/TopupController.php` | Halaman utama, proses top-up, riwayat |
| `resources/views/topup.blade.php` | Tampilan (dari `prototype/index.html`) |
| `routes/web.php` | Rute aplikasi |

## Rute
| Metode | Alamat | Fungsi |
| --- | --- | --- |
| GET | `/` | Purwarupa top-up (data dari database) |
| POST | `/topup` | Memproses top-up setelah PIN; validasi nominal diulang di server (PRD Fitur 2) dan transaksi disimpan |
| GET | `/transaksi` | Riwayat transaksi dalam JSON |

## Menjalankan di Laragon
1. Salin folder proyek ke `C:\laragon\www\` lalu klik **Start All** di Laragon.
2. Buka Terminal Laragon di folder proyek, lalu jalankan `composer install` (lewati bila folder `vendor` sudah ada).
3. Salin `.env.example` menjadi `.env`, lalu jalankan `php artisan key:generate`.
4. Buat database `topup_prd_only` (Laragon → Database, atau HeidiSQL). Pengaturan `.env`: `DB_CONNECTION=mysql`, `DB_DATABASE=topup_prd_only`, `DB_USERNAME=root`, `DB_PASSWORD=` (kosong).
5. Jalankan `php artisan migrate --seed`.
6. Buka `http://<nama-folder>.test` atau jalankan `php artisan serve` lalu buka `http://127.0.0.1:8000`.

Untuk mengembalikan data ke awal: `php artisan migrate:fresh --seed`.

## Catatan perilaku
- Total Saldo di database tidak berkurang setelah top-up (data simulasi, sama dengan purwarupa HTML); setiap transaksi tetap tercatat di tabel `transaksi_topup`.
- Kotak "Simulasikan top-up gagal" tetap ada: bila dicentang dan nominal di atas Rp1.150.000, server mencatat transaksi gagal dengan dana tidak terpotong.
- Nominal di atas saldo yang bisa digunakan ditolak oleh server walaupun lolos dari tampilan.
