# FrameStudio

**Booking jasa fotografi**: klien memilih paket (pernikahan, portrait, keluarga, produk, studio), melihat jam yang masih kosong untuk setiap fotografer, menahan jadwal, membayar DP 50%, lalu menerima link galeri setelah sesi dan pelunasan. Admin studio mengelola paket, fotografer, dan alur booking.

![Laravel](https://img.shields.io/badge/Laravel_12-FF2D20?style=flat-square&logo=laravel&logoColor=white)
![PHP](https://img.shields.io/badge/PHP_8.2-777BB4?style=flat-square&logo=php&logoColor=white)
![Blade](https://img.shields.io/badge/Blade-F05340?style=flat-square&logo=laravel&logoColor=white)
![Tailwind CSS](https://img.shields.io/badge/Tailwind_CSS_4-06B6D4?style=flat-square&logo=tailwindcss&logoColor=white)
![SQLite](https://img.shields.io/badge/SQLite-003B57?style=flat-square&logo=sqlite&logoColor=white)
![Vite](https://img.shields.io/badge/Vite-646CFF?style=flat-square&logo=vite&logoColor=white)
![Tests](https://img.shields.io/badge/tests-14_passing-2ea44f?style=flat-square)

> Proyek portofolio. Studio, fotografer, dan klien adalah **data contoh fiktif**; semua pembayaran adalah **simulasi**.

![Landing page](docs/desktop-01-landing.png)
![Dashboard admin](docs/desktop-02-admin-dashboard.png)

## Fitur

| Peran | Fitur |
|---|---|
| **Publik** | Katalog paket per kategori: durasi, jumlah foto edit, isi paket, harga & DP |
| | Pilih tanggal dan lihat jam mulai yang masih tersedia (jumlah fotografer kosong per jam). Jam yang membuat sesi lewat 21.00 disembunyikan |
| **User (klien)** | Booking paling cepat H+3 dan paling jauh 90 hari. Bisa memilih fotografer sendiri, atau sistem memilih fotografer kosong dengan jadwal paling longgar |
| | Cek bentrok berdasarkan rentang jam (bukan hanya jam mulai) untuk setiap fotografer |
| | Bayar DP 50% → terkonfirmasi, lalu pelunasan (simulasi). Batalkan sampai H-3; slot langsung terbuka lagi |
| | Dashboard: sesi berikutnya dengan progres 5 langkah, riwayat booking, link galeri |
| **Admin** | Alur status yang dijaga server: Menunggu DP → Terkonfirmasi → Sudah dipotret → Foto dikirim (wajib lunas dan link galeri https) |
| | CRUD paket (paket yang sudah punya booking dinonaktifkan, bukan dihapus); kelola fotografer aktif/nonaktif |
| | Dashboard: pemasukan bulan ini, jadwal 7 hari per fotografer, antrean pengiriman galeri, nilai booking per kategori |

Keamanan dasar: password di-hash, CSRF di semua form, rate limit login, role dicek di server, validasi semua input, dan klien hanya bisa melihat atau mengubah booking miliknya sendiri.

## Instalasi

```bash
git clone https://github.com/rizkan-jpeg/framestudio.git && cd framestudio
composer install && npm install && npm run build
cp .env.example .env && php artisan key:generate
touch database/database.sqlite && php artisan migrate --seed
php artisan serve
```

## Akun demo

| Peran | Email | Password |
|---|---|---|
| Admin (studio) | `admin@demo.test` | `password` |
| User (klien) | `user@demo.test` | `password` |

## Tes

```bash
php artisan test   # 14 tes FrameStudio: katalog, role, booking & validasi, bentrok jadwal fotografer, slot penuh, DP/pelunasan, batas batal, alur status admin, CRUD paket, fotografer
```

## Struktur

Dibangun di atas starter kit Laravel milik saya sendiri (auth admin/user, middleware role, layout, komponen Blade). File khusus FrameStudio:
- `app/Models/{Package,Photographer,Booking}.php` (cek bentrok di `Photographer::isFree()`)
- `app/Http/Controllers/{PackageController,BookingController,Admin/*}.php`
- `routes/project.php`
- `resources/views`
- `resources/css/theme.css`

## Kredit

Foto dari [Unsplash](https://unsplash.com) (lisensi Unsplash): Alexander Dummer, Szabo Viktor, George Pagan III, Jeppe Mønster, Cameron Stow, Dan Morris, Štefan Štefančík, Danie Franco, Rachel McDermott, Ryan Waring, Reuben Mansell, Alex Lvrs, Allen Taylor, Jessica Rockowitz, Nathan Dumlao. Font: Cormorant Garamond & Manrope (Bunny Fonts).

Dikembangkan dengan bantuan AI (Claude): saya menentukan scope, arah desain, dan meninjau serta menguji hasilnya.
