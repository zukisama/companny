# Tailwind/Vite Assets Patch

Tambahkan file ini ke root project Laravel kamu (merge folder). Lalu jalankan:
1. `npm install`
2. `npm run dev` (atau `npm run build`)
3. `php artisan optimize:clear` (opsional)

Pastikan layout Blade punya:
```
@vite(['resources/css/app.css','resources/js/app.js'])
```
