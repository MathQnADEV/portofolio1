# Rancangan Portofolio Shaquille

Hasil sesi tanya jawab 25 Desember 2026. Istilah mengikuti [GLOSSARY.md](../GLOSSARY.md), dan alasan teknis ada di [adr/](adr/).

## Tujuan

Situs pribadi di `shaq.work` untuk menarik perhatian orang pada karya Shaquille. Gaya, susunan, dan geraknya mengikuti `mono-weekend.photo`. Shaquille memperbarui isinya sendiri dari panel admin.

## Tampilan

| Unsur | Keputusan                                                                                                                                        |
| ----- | ------------------------------------------------------------------------------------------------------------------------------------------------ |
| Warna | Krem `#fafaeb`, hitam `#222`, merah bara `#b0381c` sebagai warna utama, dan satu aksen per bagian yang diambil dari gambar dunia                 |
| Font  | JetBrains Mono untuk semua teks, M PLUS 1 Code untuk huruf Jepang                                                                                |
| Logo  | Stiker 灼 tanpa tulisan SHAQ; nama lengkap tampil di bawahnya pada layar pertama                                                                 |
| Dunia | Satu gambar melingkar pilihan Shaquille, gabungan 5 suasana. Diunggah lewat panel admin dan tidak masuk repo                                     |
| Tokoh | Foto asli di layar pertama, versi anime Shaquille di empat bagian lain                                                                           |
| Gerak | Dunia berputar 72° per bagian dan membesar 2x setelah layar pertama; layar pembuka dan perpindahan halaman berupa lingkaran warna; kursor khusus |

Pengunjung yang mematikan animasi di perangkatnya melihat dunia diam. Di HP, susunannya menjadi satu kolom.

Gambar, logo, dan kode mono tidak disalin. Yang diikuti adalah ukuran, susunan, dan waktu geraknya.

## Halaman depan

**Layar pertama:** kalimat pembuka dan logo di kiri, foto di tengah, tombol Unduh CV di kanan atas, kabar yang disematkan di kanan tengah, proyek unggulan di kiri bawah.

| Bagian      | Tata letak     | Isi                                                             |
| ----------- | -------------- | --------------------------------------------------------------- |
| 01 News     | Daftar         | Kabar terbaru, tersusun sendiri                                 |
| 02 About    | Cerita         | Teks dari panel admin                                           |
| 03 Awards   | Tumpukan kartu | LKS Nasional, IDSECCONF, Sipakainge, BNSP                       |
| 04 Projects | Pita poster    | Jennae River Land, X-Property, EksporIn, Perpustakaan HMS FT-UH |

**Penutup:** logo dengan tulisan melingkar, serta tautan email, LinkedIn, dan GitHub. Tidak ada formulir dan nomor telepon.

## Halaman lanjutan

- Daftar proyek dan detail tiap proyek.
- Daftar prestasi dan sertifikat, dengan tanggal terbit, masa berlaku, dan kredensial.
- Pengalaman: Kaladipa, Telkom AI Center of Excellence, Multitech, dan GDGoC UNM.
- Anime favorit: judul, alasan, dan tautan ke situs resminya.
- Game: Build game dari Genshin Impact dan game lain, bisa juga dipakai sebagai Bagian di halaman depan.

## Bahasa

Indonesia, Inggris, dan Jepang, masing-masing dengan alamat sendiri. Kunjungan pertama mengikuti bahasa browser, dan bahasa Inggris bila tidak dikenali. Judul besar tetap berbahasa Inggris. Di versi Jepang, nama ditulis シャキール.

## Panel admin

Satu akun di `/admin`, tanpa pendaftaran, dengan verifikasi dua langkah. Halaman login tidak ditautkan dari situs. Akun dibuat dan dipulihkan lewat terminal, jadi tidak ada formulir lupa sandi.

| Yang dikelola | Isian                                                                                |
| ------------- | ------------------------------------------------------------------------------------ |
| Proyek        | Nama, peran, tahun, cerita, foto, teknologi, tautan situs dan repo, tanda unggulan   |
| Sertifikat    | Nama, penerbit, tanggal, masa berlaku, kredensial, gambar atau PDF                   |
| Prestasi      | Nama, hasil, penyelenggara, tahun, tim atau sendiri, bukti                           |
| Pengalaman    | Tempat, peran, masa kerja, cerita                                                    |
| Build game    | Disalin dari Enka.Network untuk Genshin Impact, atau diisi manual untuk game apa pun |
| Bagian        | Judul, tata letak, isi, urutan, tampil atau tersembunyi, gambar tokoh                |
| Umum          | Kalimat pembuka, teks About, kontak, file CV, gambar dunia, anime favorit            |

Semua isi punya status Draf atau Terbit, dan kolom terpisah untuk versi Indonesia, Inggris, dan Jepang. Isi awal diterjemahkan langsung saat pembangunan. Tombol Terjemahkan menyusul.

## Peran di proyek awal

| Proyek                 | Peran                                           |
| ---------------------- | ----------------------------------------------- |
| Jennae River Land      | CTO Kaladipa, Lead Full-Stack Developer         |
| X-Property             | CTO Kaladipa, Full-Stack Developer              |
| EksporIn               | Full-Stack Developer, AI Connect Innovation Lab |
| Perpustakaan HMS FT-UH | Full-Stack Developer                            |

Tangkapan layar proyek klien memakai data contoh.

## Teknis

- Laravel 13, Inertia 3, React 19, Tailwind 4, dengan GSAP dan Lenis untuk gerak. SQLite di laptop, MySQL di Hostinger.
- Judul, deskripsi, dan gambar pratinjau tautan ditulis dari server, supaya terbaca mesin pencari dan aplikasi pesan.
- Font disimpan di server sendiri. Gambar unggahan diperkecil dan diubah ke WebP.
- Kode masuk ke repo publik `MathQnADEV/portofolio1`. File `.env`, foto mentah, sertifikat asli, dan CV bernomor telepon tidak ikut.

## Urutan pengerjaan

Rinciannya ada di issue repo `MathQnADEV/portofolio1`, satu milestone per tahap.

1. Data dan panel admin.
2. Halaman depan beserta geraknya.
3. Halaman lanjutan dan tiga bahasa.
4. Isi awal, CV tanpa nomor telepon, dan pemeriksaan di HP.
5. Rilis ke Hostinger dan pemindahan `shaq.work`.
