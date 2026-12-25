# Portofolio Shaquille

Situs pribadi Shaquille Rashaun Sahl Tamrin di [shaq.work](https://shaq.work). Pengunjung melihat proyek, prestasi, dan sertifikat, lalu bisa memeriksa buktinya. Isinya dikelola sendiri lewat panel admin.

> Sedang dibangun. Rencana dan kemajuannya ada di [Issues](https://github.com/MathQnADEV/portofolio1/issues).

## Teknologi

| Bagian      | Dipakai                                         |
| ----------- | ----------------------------------------------- |
| Server      | PHP 8.4, Laravel 13, Fortify                    |
| Tampilan    | React 19, Inertia 3, TypeScript, Tailwind CSS 4 |
| Database    | SQLite di laptop, MySQL di server               |
| Pemeriksaan | Pest, Larastan, Pint, Vite+, GitHub Actions     |

## Menjalankan di laptop

Perlu PHP 8.4, Composer, dan Node.js sesuai [.nvmrc](.nvmrc).

```bash
git clone https://github.com/MathQnADEV/portofolio1.git
cd portofolio1
composer setup
composer dev
```

`composer setup` memasang semua pustaka, membuat `.env` dan database SQLite, lalu membangun tampilannya. Build pertama butuh internet karena mengunduh font.

Pengguna Laravel Herd cukup menjalankan `npm run dev`, lalu membuka alamat `.test` miliknya.

## Akun admin

Situs ini hanya punya satu akun, dan tidak ada halaman pendaftaran. Akunnya dibuat dari terminal:

```bash
php artisan admin:create
```

Panel admin ada di `/admin`. Setelah masuk, nyalakan verifikasi dua langkah di **Pengaturan → Keamanan**.

Lupa sandi atau kehilangan ponsel? Jalankan perintah ini di server. Sandinya diganti dan verifikasi dua langkah dimatikan:

```bash
php artisan admin:recover
```

## Pemeriksaan

```bash
composer ci:check
```

Perintah ini memeriksa format, tipe, dan menjalankan semua tes, sama seperti di GitHub Actions. Untuk merapikan format secara otomatis:

```bash
composer lint
npm run check:fix
```

## Susunan kode

| Letak                                    | Isi                                         |
| ---------------------------------------- | ------------------------------------------- |
| `resources/js/pages`                     | Halaman, satu file per alamat               |
| `resources/js/components`                | Komponen, termasuk logo                     |
| `lang/{id,en,ja}`                        | Teks tetap di situs, satu folder per bahasa |
| `resources/css/app.css`                  | Warna situs dan aksen tiap bagian           |
| `vite.config.ts`                         | Daftar font yang diunduh saat build         |
| [GLOSSARY.md](GLOSSARY.md)               | Arti istilah yang dipakai di kode dan issue |
| [docs/PRD.md](docs/PRD.md)               | Tujuan, isi, aturan, dan keputusan          |
| [docs/gaya-situs.md](docs/gaya-situs.md) | Ukuran dan gerak halaman pengunjung         |
| [docs/gaya-panel.md](docs/gaya-panel.md) | Pola tampilan panel admin                   |
| [docs/adr](docs/adr)                     | Alasan di balik keputusan teknis            |

## Yang tidak masuk repo

File `.env`, database, foto mentah, sertifikat asli, CV, dan gambar dunia tidak disimpan di sini. Gambar untuk situs diunggah lewat panel admin.

## Karya pihak lain

- Font [JetBrains Mono](https://github.com/JetBrains/JetBrainsMono), [M PLUS 1 Code](https://github.com/coz-m/MPLUS_FONTS), dan [Zen Maru Gothic](https://github.com/googlefonts/zen-marugothic) (bentuk logo), dengan SIL Open Font License.
- Kerangka awal dari [Laravel React Starter Kit](https://github.com/laravel/react-starter-kit), lisensi MIT.
