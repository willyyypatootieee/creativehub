# CreativeHub

CreativeHub adalah marketplace jasa kreatif yang mempertemukan pembeli dengan freelancer. Pembeli dapat mencari layanan, membayar melalui Midtrans Snap, dan memantau pesanan sampai selesai. Freelancer dapat menerbitkan layanan, berdiskusi dengan pembeli, dan mengirim hasil pekerjaan dari ruang pesanan.

## Fitur utama

| Peran | Fitur |
| --- | --- |
| Pembeli | Menjelajahi katalog dan profil freelancer, menyimpan layanan, membayar pesanan, berkirim pesan, meminta revisi, dan menulis ulasan terverifikasi. |
| Freelancer | Membuat dan mengelola layanan, berkirim pesan dengan pembeli, serta mengirim hasil pekerjaan dan revisi. |
| Admin | Memantau transaksi dan sengketa, serta mencatat pengembalian dana dan pencairan yang sudah dikonfirmasi di luar aplikasi. |

Pesan dikirim melalui HTTP dan diterima secara langsung melalui Server-Sent Events (SSE). Percakapan hanya dapat diakses oleh pembeli dan freelancer yang terlibat dalam pesanan.

## Alur pesanan

```mermaid
flowchart TD
    A[Temukan layanan di katalog] --> B[Checkout dengan Midtrans Snap]
    B --> C{Pembayaran dikonfirmasi?}
    C -->|Belum| D[Pesanan menunggu pembayaran]
    D --> C
    C -->|Ya| E[Freelancer mengerjakan pesanan]
    E --> F[Freelancer mengirim hasil]
    F --> G{Tanggapan pembeli}
    G -->|Minta revisi| E
    G -->|Terima hasil| H[Pesanan selesai]
    H --> I[Pembeli dapat memberikan ulasan]
```

Status pembayaran dan status pengerjaan dicatat secara terpisah. Pembeli dan freelancer dapat berdiskusi melalui menu **Pesan** selama mengerjakan pesanan.

## Menjalankan secara lokal

**Prasyarat:** PHP 8.5, Composer 2, Node.js 20.19.x atau 22.12 ke atas, npm, serta SQLite atau MySQL/MariaDB. Aktifkan `pdo_sqlite` untuk SQLite dan pengujian, atau `pdo_mysql` untuk MySQL/MariaDB.

### 1. Pasang dependensi

Jalankan dari direktori proyek. Untuk instalasi baru, buat `.env` dan kunci aplikasi:

```bash
composer install
cp .env.example .env
php artisan key:generate
npm ci
npm run build
```

Jika proyek sudah memiliki `.env`, gunakan konfigurasi yang ada dan lewati pembuatan kunci aplikasi.

### 2. Pilih basis data

**SQLite** adalah pilihan bawaan di `.env.example`. Buat berkas basis datanya jika belum ada:

```bash
touch database/database.sqlite
```

**MySQL/MariaDB (termasuk Env Kit):** jalankan layanan basis data, buat basis data `creativehub`, lalu sesuaikan `.env` dengan koneksi lokal Anda:

```dotenv
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=creativehub
DB_USERNAME=root
DB_PASSWORD=
```

Gunakan nama pengguna dan kata sandi dari instalasi Anda. Jika muncul `could not find driver`, jalankan `php --ini` dan `php -m` di terminal yang sama dengan Artisan. Pastikan konfigurasi PHP tersebut memuat driver PDO yang sesuai, lalu mulai ulang server.

### 3. Isi data demo dan jalankan aplikasi

```bash
php artisan config:clear
php artisan migrate --seed
php artisan serve
```

Buka [http://localhost:8000](http://localhost:8000). Untuk pengembangan frontend, jalankan `npm run dev` di terminal terpisah.

## Akun demo

Seeder menyediakan akun berikut pada lingkungan `local` dan `testing`. Kata sandi semua akun demo adalah `password`.

| Peran | Email | Halaman masuk |
| --- | --- | --- |
| Pembeli | `buyer@kreatifhub.test` | `/login` |
| Freelancer | `freelancer@kreatifhub.test` | `/login` |
| Admin | `admin@kreatifhub.test` | `/admin/login` |

Gunakan dua sesi browser terpisah untuk mencoba percakapan pembeli dan freelancer pada pesanan `KH-DEMO-AKTIF`. Pesanan demo ini sudah berstatus dibayar sehingga dapat digunakan tanpa kredensial Midtrans.

## Pembayaran Midtrans Sandbox

Untuk mencoba checkout dengan Midtrans, isi kunci Sandbox di `.env`:

```dotenv
MIDTRANS_IS_PRODUCTION=false
MIDTRANS_SERVER_KEY=
MIDTRANS_CLIENT_KEY=
```

Atur alamat notifikasi pembayaran di dashboard Midtrans agar mengarah ke `/midtrans/notifications` pada domain yang bisa dijangkau Midtrans. Untuk pengujian dari mesin lokal, gunakan alamat HTTPS publik yang meneruskan permintaan ke aplikasi.

## Pengujian

```bash
php artisan test
```

Pengujian menggunakan SQLite dalam memori. Pengujian checkout menggunakan respons Midtrans tiruan sehingga tidak membutuhkan akun Sandbox.
