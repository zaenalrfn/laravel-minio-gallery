# Laravel MinIO Gallery

Sistem manajemen artikel modern yang dibangun dengan **Laravel 13**, **Inertia.js v3**, dan **Vue 3**. Proyek ini dilengkapi dengan fitur penyimpanan gambar privat yang aman menggunakan **MinIO** (S3-compatible) dan dashboard premium yang sangat responsif.

## 🚀 Tech Stack

- **Backend**: [Laravel 13](https://laravel.com)
- **Frontend**: [Vue 3](https://vuejs.org) dengan [Inertia.js v3](https://inertiajs.com)
- **Styling**: [Tailwind CSS 4](https://tailwindcss.com)
- **Storage**: [MinIO](https://min.io) (Penyimpanan Objek kompatibel S3)
- **UI Components**: Komponen gaya Shadcn dengan [Lucide Icons](https://lucide.dev)
- **Routing**: [Laravel Wayfinder](https://github.com/laravel/wayfinder) (Routing ter-typing penuh untuk TypeScript)
- **Database**: MySQL dengan identifier UUID
- **Bahasa**: PHP 8.3+ dan TypeScript

## ✨ Fitur Unggulan

- **Manajemen Artikel**: Operasi CRUD lengkap untuk artikel blog.
- **Sistem Kategori**: Mengatur artikel ke dalam kategori dengan pembuatan slug otomatis.
- **Penyimpanan Gambar Privat**: Gambar disimpan di MinIO dan dilayani melalui proxy Laravel yang aman.
- **Persistent Layouts**: Navigasi mulus tanpa muat ulang halaman menggunakan fitur terbaru Inertia v3.
- **Breadcrumbs Dinamis**: Breadcrumbs yang ter-typing penuh dan dinamis untuk navigasi yang mendalam.
- **UI Premium**: Dashboard dengan mode gelap/terang modern dan estetika yang mewah.

## 🛠️ Instalasi

### 1. Clone repositori
```bash
git clone <url-repositori>
cd laravel-minio-galery
```

### 2. Instal dependensi
```bash
composer install
npm install
```

### 3. Setup Lingkungan (Environment)
Salin file contoh environment dan buat kunci aplikasi:
```bash
cp .env.example .env
php artisan key:generate
```

### 4. Konfigurasi Database & MinIO
Edit file `.env` Anda dan atur kredensial database serta MinIO Anda.

**Contoh Konfigurasi MinIO:**
```env
FILESYSTEM_DISK=s3
AWS_ACCESS_KEY_ID=kunci_akses_minio_anda
AWS_SECRET_ACCESS_KEY=kunci_rahasia_minio_anda
AWS_DEFAULT_REGION=us-east-1
AWS_BUCKET=nama_bucket_anda
AWS_ENDPOINT=endpoint_minio_anda
AWS_USE_PATH_STYLE_ENDPOINT=true
```

### 5. Jalankan Migrasi
```bash
php artisan migrate
```

### 6. Generate Route Ter-typing (Wayfinder)
```bash
php artisan wayfinder:generate
```

### 7. Jalankan Server Pengembangan
```bash
# Terminal 1
php artisan serve

# Terminal 2
npm run dev
```

## 📸 Proxy Gambar
Proyek ini menggunakan proxy aman untuk melayani gambar dari MinIO. Gambar tidak bersifat publik secara default. Akses melalui:
`GET /articles/{article}/image` (ditangani oleh `ArticleController@image`)

## 📄 Lisensi
Proyek ini adalah perangkat lunak sumber terbuka yang dilisensikan di bawah [lisensi MIT](https://opensource.org/licenses/MIT).
