# AltaraPix

**Pixels in the Clouds.** — Platform galeri & database foto pesawat **virtual aviation** (flight simulator) berbasis Laravel. Dark-mode, padat informasi, berfokus pada fotografi.

> Semua foto di AltaraPix adalah **virtual aviation** (screenshot simulator) — bukan foto pesawat nyata.

---

## Stack

| Komponen | Versi |
|---|---|
| Framework | Laravel 13 (Blade) |
| PHP | 8.3+ (diuji di 8.5) |
| Database | MySQL / MariaDB (produksi: TiDB Cloud Serverless) |
| CSS | Tailwind CSS 3 |
| Interaktivitas | Alpine.js |
| Tipografi | Caveat (judul), Patrick Hand (teks), Special Elite (data teknis) |
| Peta | Leaflet.js |
| Auth | Laravel Breeze (Blade) |
| Image | intervention/image v4 (driver GD) |
| Storage S3 (opsional) | league/flysystem-aws-s3-v3 |

---

## Persyaratan

- PHP 8.3+ dengan ekstensi: `pdo_mysql`, `fileinfo`, `mbstring`, **`gd`** (watermark/thumbnail)
- Composer 2
- Node.js 20+ & npm
- MySQL/MariaDB

---

## Instalasi (lokal)

```bash
git clone <repo-url> altarapix && cd altarapix

# Dependensi backend
composer install

# Dependensi frontend + build
npm install
npm run build

# Konfigurasi lingkungan
cp .env.example .env
php artisan key:generate

# Siapkan database (mis. altarapix_db), sesuaikan DB_* di .env
php artisan migrate --seed

# Symlink storage (agar foto tampil di /storage)
php artisan storage:link

# Jalankan server
php artisan serve
```

Buka `http://localhost:8000`.

> **Catatan PHP:** pastikan `upload_max_filesize = 8M` dan `post_max_size = 10M` (agar batas 5MB milik Laravel yang menegakkan), dan ekstensi **GD** aktif (`php-gd`).

### Akun hasil seeder

Seeder membuat 1 admin + 2 user demo (khusus lokal) dengan kredensial dari env:

| Env | Untuk |
|---|---|
| `SEED_ADMIN_EMAIL` | Email akun admin |
| `SEED_ADMIN_PASSWORD` | Password akun admin |
| `SEED_DEMO_PASSWORD` | Password user demo |

Kalau env-nya kosong, password **di-generate acak** dan ditampilkan sekali di output `php artisan db:seed`. Jangan pakai akun demo di produksi — dan jangan pernah commit kredensial ke repo.

Seeder juga mengisi 6 maskapai, 5 tipe pesawat, 5 bandara, dan 12 foto dummy.

---

## Fitur

**Publik**

- **Home** (`/`) — *Photo of the Week* (pemenang minggu lalu yang dikunci tiap Senin oleh scheduler; fallback rolling 7 hari sebelum lock pertama), search terpadu (registrasi, maskapai, tipe, bandara, **dan spotter** via nama/`@username`), grid responsif, pagination 12.
- **Feed** (`/feed`) — feed vertikal full-screen ala sosmed: scroll-snap per foto, backdrop blur, like, komentar (bottom sheet), share, simpan, infinite scroll, tab **For You / Following**.
- **Explore** (`/explore`) — tab **Foto** (filter maskapai/bandara/tipe + urut Terbaru/Populer) dan tab **Spotter** (saran follow + cari nama/username).
- **Detail foto** — foto besar, metadata monospace, peta Leaflet, OG tag dinamis, view count, like, komentar (1 level reply), report (3 laporan → auto-hide).
- **Profil publik** (`/u/{username}`) — cover, avatar (URL eksternal / foto / default), bio, statistik, follow, grid foto, tab **Disimpan** (khusus pemilik).
- **Notifikasi** — like, komentar, balasan, follow, dan foto dihapus moderator; badge unread di navbar & bottom nav, polling ringan 60 detik.
- **Tema** hand-drawn sketchbook: mode terang = kertas (default) & mode gelap = papan tulis (toggle, tersimpan di localStorage) + bottom nav mobile.
- **Event accent** musiman: `config/event.php` (bisa dioverride `.env` `EVENT_THEME=natal`, `none` untuk mematikan, auto-expire lewat `until`) → `<html data-event="natal">` menambah aksen Natal & Tahun Baru (tombol merah, salju halus, topi santa di logo, lampu footer, sapaan, chip di POTW).
- **About** (`/about`) — tentang komunitas, panduan singkat, Support AltaraPix (QRIS).

**Upload**

- Langsung tayang (`visible`), maks 5MB (`.jpg/.jpeg/.png`), registrasi bebas → dinormalisasi UPPERCASE.
- Maskapai / tipe pesawat / bandara input teks bebas → find-or-create.
- Diproses jadi: original + thumbnail 600px + varian feed (~1200px), watermark `© [Nama] - AltaraPix`, kualitas 80%.
- Rate limit 5 upload/jam/user.

**Admin** (role `admin`; alamat panel tidak dipublikasikan & tidak ditautkan dari UI publik)

- Moderasi foto: tab Semua/Visible/Hidden/Dilaporkan, cari (registrasi/uploader/maskapai), urut Terbaru/Terlaporkan/Populer/Terlama, ringkasan angka.
- Aksi: Hide, Unhide (sekaligus bersihkan laporan), Hapus permanen + alasan → uploader dapat notifikasi; semua file (original, thumbnail, feed) ikut terhapus.
- Moderasi komentar & manajemen user (jadikan/cabut admin; guard minimal 1 admin & tidak bisa ubah role sendiri).
- Insights: rentang 7/30 hari/semua, pencarian kosong teratas, top 404, statistik ringkas, reset log.

**Lain-lain**

- SEO: `sitemap.xml` dinamis, `robots.txt` dinamis (disallow area privat), canonical, OG/Twitter default (`public/images/og-default.png`).
- Security headers: `X-Content-Type-Options`, `X-Frame-Options`, `Referrer-Policy`, `Permissions-Policy`.
- 404 kustom "Pesawat Nyasar".

---

## Perintah artisan

| Perintah | Fungsi |
|---|---|
| `php artisan photos:feed-variants` | Backfill varian feed (~1200px) untuk foto lama |
| `php artisan weekly:lock [--week=YYYY-MM-DD]` | Kunci pemenang Photo of the Week untuk minggu yang dimaksud (dijadwalkan tiap Senin 00:05) |
| `php artisan schedule:work` | Jalankan scheduler (di produksi/container) |

---

## Struktur file utama

```
app/
├── Console/Commands/   LockWeeklyWinners, BackfillFeedVariants
├── Http/
│   ├── Controllers/    Home, Feed, Explore, Photo, PublicProfile, Follow, Notification, Profile,
│   │                   About, Sitemap, Admin, AdminInsights
│   ├── Middleware/     IsAdmin, SecurityHeaders
│   └── Requests/       StorePhotoRequest, StoreCommentRequest, ProfileUpdateRequest
├── Models/             User, Airline, Aircraft, Airport, Photo, Like, Comment, Report,
│                       Save, Follow, WeeklyWinner, SearchLog, NotFoundLog
├── Notifications/      PhotoLiked, PhotoCommented, CommentReplied, UserFollowed, PhotoRemoved
├── Services/           PhotoImageService
├── View/Components/    FeedLayout
└── helpers.php         photo_disk(), photo_url(), user_avatar_url()
database/
├── migrations/
└── seeders/            DatabaseSeeder
resources/views/        layouts, home, feed, explore, photos, profile, notifications, admin, auth, errors,
                        components (photo-card, user-card, confirm-modal, theme-toggle, ...)
public/images/          qris.png, og-default.png, default-avatar.png
```

---

## Catatan teknis

- Foto disimpan di disk `PHOTO_DISK` (default `public` → `/storage`). Untuk S3/R2: `PHOTO_DISK=s3` + kredensial `AWS_*` di `.env` (`league/flysystem-aws-s3-v3` sudah terpasang).
- Timezone `Asia/Jakarta`, locale `id`.
- Cache halaman guest 60 detik (home) + aset Vite: jalankan `php artisan cache:clear` tiap deploy agar nama file aset baru kepakai.
- Scheduler: di container produksi pakai `php artisan schedule:work` (sudah ada di supervisor), atau cron `* * * * * php artisan schedule:run`.
- Tabel `aircrafts` memakai nama jamak eksplisit (Laravel menganggap "aircraft" uncountable) — lihat `#[Table('aircrafts')]` pada model `Aircraft`.
- Tema memakai CSS variable + `data-theme` di `<html>` (tanpa rebuild per user): default kertas (light), `data-theme="dark"` = papan tulis.
- Gaya hand-drawn: token gambar (`--sketch-ink`, `--sketch-paper`, `--sketch-shadow`, `--sketch-accent`) + komponen `.card`, `.btn*`, `.input`, `.sketch-chip`, `.sketch-btn`, `.sketch-tabs`, `.sketch-sheet`, `.ink-divider`.
