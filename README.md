# Laravel + Tailwind CMS-like Starter (Drop-in)

Starter ini menambahkan **CRUD mirip WordPress** (Page, Post, Category/Tag, Menu, Settings) ke proyek **Laravel 11 + Tailwind**.
Cukup buat project Laravel baru, pasang Breeze + Tailwind, lalu **copy isi folder ini** ke root project Anda.

## 1) Buat proyek & auth
```bash
composer create-project laravel/laravel company
cd company

composer require laravel/breeze --dev
php artisan breeze:install blade
npm install
```

## 2) Tailwind (jika belum)
```bash
npm install -D tailwindcss postcss autoprefixer
npx tailwindcss init -p
```
`tailwind.config.js` minimal:
```js
export default {
  content: ["./resources/**/*.blade.php","./resources/**/*.js"],
  theme: { extend: {} },
  plugins: [],
}
```
`resources/css/app.css`:
```css
@tailwind base;
@tailwind components;
@tailwind utilities;
```

## 3) Salin starter ini
Copy seluruh isi folder `app/`, `database/`, `resources/`, `routes/` dari **starter** ke proyek Anda (merge/replace jika diminta).

## 4) Migrasi DB
```bash
php artisan migrate
```

## 5) Jalankan dev server
```bash
npm run dev
php artisan serve
```

## 6) Login admin
Buat user via Breeze (register), lalu akses **/admin**.  
Buat **Menu** bernama **Main**, tambah **Items** (URL atau link ke Page), maka akan otomatis tampil di header.

## Catatan
- Home page mengambil Page dengan slug `home` (publish agar tampil).
- Blog list sederhana ada di sidebar Home (daftar 6 posting terbaru).
- Untuk WYSIWYG (opsional), pasang CKEditor/TinyMCE dan render di form `textarea` admin.
- Untuk Role/Permission (opsional): gunakan `spatie/laravel-permission`.
- Untuk Media Library (opsional): `spatie/laravel-medialibrary`.
- Route penampil halaman: `/{slug}` (kecuali `/admin`). Pastikan slug unik.

## Struktur CRUD yang tersedia
- Admin Pages: `/admin/pages`
- Admin Posts: `/admin/posts`
- Admin Menus: `/admin/menus` (+ add/update/delete items)
- Admin Settings: `/admin/settings` (contoh: site.title, site.tagline, site.home_slug)

Semoga membantu! 🚀
