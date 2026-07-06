# 🌐 UnissVerse — Forum Universitas

Platform forum diskusi mahasiswa berbasis Laravel + Neon PostgreSQL, dengan tampilan mirip Threads.

---

## 🗂️ Struktur Project

```
unissverse/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuthController.php       ← Login, Register, Logout
│   │   ├── PostController.php       ← CRUD post, Like, Repost, Bookmark
│   │   └── ProfileController.php   ← Profil, Edit, Follow
│   └── Models/
│       ├── User.php    ├── Post.php     ├── Category.php
│       ├── Like.php    ├── Repost.php   ├── Bookmark.php
│       └── Hashtag.php
├── database/
│   ├── migrations/
│   │   ├── ..._create_users_table.php
│   │   └── ..._create_posts_table.php   ← posts, likes, reposts, follows, dll
│   └── seeders/DatabaseSeeder.php       ← Data dummy siap pakai
├── resources/views/
│   ├── layouts/app.blade.php            ← Layout utama (sidebar + feed)
│   ├── auth/login.blade.php
│   ├── auth/register.blade.php
│   ├── posts/index.blade.php            ← Halaman utama / beranda
│   ├── posts/feed.blade.php             ← Feed following
│   ├── posts/show.blade.php             ← Detail post + replies
│   ├── profile/show.blade.php           ← Halaman profil
│   ├── profile/edit.blade.php           ← Edit profil
│   └── components/post-card.blade.php  ← Komponen kartu post
└── routes/web.php                       ← Semua routing
```

---

## ⚙️ Instalasi Step-by-Step

### 1. Buat project Laravel baru

```bash
composer create-project laravel/laravel unissverse
cd unissverse
```

### 2. Copy semua file dari project ini ke folder Laravel kamu

Salin semua file sesuai struktur di atas ke dalam project Laravel yang baru dibuat.

### 3. Setup Neon PostgreSQL

1. Buka [console.neon.tech](https://console.neon.tech)
2. Klik **"New Project"**
3. Isi nama project: `unissverse`
4. Pilih region: **Asia Pacific (Singapore)** untuk performa terbaik di Indonesia
5. Setelah project dibuat, klik **"Connection Details"**
6. Pilih tab **"PHP (PDO)"** atau **"psql"** untuk melihat connection string

**Contoh connection string Neon:**
```
postgresql://unissverse_owner:AbCdEfGh12345@ep-cold-forest-123456.ap-southeast-1.aws.neon.tech/unissverse?sslmode=require
```

### 4. Konfigurasi .env

```bash
cp .env.example .env
php artisan key:generate
```

Edit `.env`:
```env
APP_NAME=UnissVerse
APP_URL=http://localhost:8000

DB_CONNECTION=pgsql
DB_HOST=ep-cold-forest-123456.ap-southeast-1.aws.neon.tech   # Ganti!
DB_PORT=5432
DB_DATABASE=unissverse
DB_USERNAME=unissverse_owner    # Ganti!
DB_PASSWORD=AbCdEfGh12345       # Ganti!
DB_SSLMODE=require
```

### 5. Install dependencies & migrate

```bash
composer install

# Jalankan migrasi + seeder (data dummy)
php artisan migrate --seed

# Buat link storage untuk upload foto
php artisan storage:link
```

### 6. Jalankan server

```bash
php artisan serve
```

Buka di browser: **http://localhost:8000**

---

## 🔐 Akun Default (Setelah Seeder)

| Role   | Email                           | Password   |
|--------|----------------------------------|------------|
| Admin  | admin@unissverse.ac.id           | `password` |
| Dosen  | rizki.prasetyo@dosen.univ.ac.id  | `password` |
| Mhs 1  | budi@mhs.univ.ac.id              | `password` |
| Mhs 2  | sari@mhs.univ.ac.id              | `password` |

---

## 🎯 Fitur Lengkap

### ✅ Sudah Jadi
- **Auth** — Register (dengan NIM, Fakultas, Jurusan, Angkatan), Login, Logout
- **Post** — Buat post (max 500 karakter), Upload gambar, Pilih kategori
- **Interaksi** — Like ❤️, Repost 🔁, Bookmark 🔖, Balas 💬
- **Profil** — Halaman profil, Edit profil, Upload avatar
- **Follow** — Follow/Unfollow user, Halaman Followers/Following
- **Hashtag** — Auto-detect #hashtag, Trending hashtags
- **Feed** — "Semua" (explore) + "Following" (personal feed)
- **Thread** — Reply berantai seperti Threads
- **Kategori** — 8 kategori forum (Akademik, Beasiswa, Lowongan, dll)
- **Badge** — Verified badge untuk akun terverifikasi kampus
- **Responsive** — Mobile-friendly dengan bottom nav bar
- **Role** — Student, Lecturer, Staff, Admin

### 🔜 Bisa Dikembangkan
- Notifikasi real-time (Laravel Echo + Pusher)
- Search global (post & user)
- Direct message
- SSO dengan sistem akademik kampus (LDAP/OAuth)
- Moderasi konten
- Laporan post

---

## 🗄️ Skema Database (Neon PostgreSQL)

```
users              → Data mahasiswa/dosen/staff
posts              → Post & reply (self-referential)
categories         → Kategori forum (8 default)
likes              → Pivot: user ↔ post
reposts            → Pivot: user ↔ post  
bookmarks          → Pivot: user ↔ post
follows            → Pivot: follower ↔ following
hashtags           → Daftar hashtag + counter
hashtag_post       → Pivot: hashtag ↔ post
notifications      → Sistem notifikasi (UUID)
sessions           → Session database
```

---

## 🎨 Desain

Tampilan terinspirasi dari **Threads** dengan penyesuaian:
- **Dark mode** — Default gelap dengan aksen ungu (`#a78bfa`)
- **Font** — Sora (body) + Space Mono (logo/header)
- **Layout** — 3 kolom: sidebar kiri, feed tengah, widget kanan
- **Mobile** — Bottom navigation bar
- **Animasi** — Fade-in kartu post, hover states

---

## 🔧 Kustomisasi Kampus

Sesuaikan di `DatabaseSeeder.php`:
```php
// Ganti nama fakultas sesuai universitas kamu
$categories = [
    ['name' => 'Teknik', ...],
    ['name' => 'Kedokteran', ...],
    // dst.
];
```

Sesuaikan domain email di `.env`:
```env
MAIL_FROM_ADDRESS="noreply@namaUniversitas.ac.id"
```

---

## 📞 Support

Dibuat dengan ❤️ untuk civitas akademika.  
Built on: **Laravel 11** + **Neon PostgreSQL** + **Blade Templates**
