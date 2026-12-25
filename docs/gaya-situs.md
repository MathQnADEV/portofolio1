# Gaya situs publik

Lampiran [PRD](PRD.md). Isinya hasil membaca seluruh CSS dan skrip `mono-weekend.photo` pada 25 Desember 2026, kecuali halaman Blu-ray & DVD yang saat itu kosong. Angka di sini adalah ukuran acuan. Kodenya ditulis sendiri.

## 1. Satuan

Mono mengecilkan ukuran mengikuti layar dan tidak membesarkannya melewati ukuran rancangan.

| Layar         | Lebar acuan | Tinggi acuan | Rumus                                     |
| ------------- | ----------- | ------------ | ----------------------------------------- |
| Mulai 769 px  | 1200        | 640          | `min(n / 1200 * 100vw, n px)`             |
| Sampai 768 px | 750         | 1296         | `n / 750 * 100vw`, jadi separuhnya di 375 |

Unsur di layar pertama dan penanda Bagian juga dibatasi tinggi layar: `min(n / 1200 * 100vw, n / 640 * 100vh, n px)`. Di bawah ini, `n u` berarti ukuran pada lebar acuan HP.

## 2. Ciri yang berulang

- **Garis tipis:** kotak isi hanya bergaris 1 px `#222` di atas dan bawah, tanpa bayangan dan tanpa sudut bulat. Di HP garisnya 2 u.
- **Stabilo:** teks terpilih atau disorot diberi warna setinggi 40% di bagian bawah huruf, tumbuh dari kiri dan menyusut ke kanan. Di menu 0,4 detik, di judul daftar 0,8 detik.
- **Isi penuh:** tombol dan tab berubah dengan latar yang menyapu dari kiri selama 0,4 detik. Panahnya bergeser 50% sesudah 0,2 detik.
- **Aksen bergantian:** baris ganjil memakai aksen pertama, baris genap aksen kedua. Berlaku untuk tanggal, label, dan judul kecil.
- **Lingkaran bertulisan:** dua lapis berputar berlawanan arah, 18 detik sekali putar.
- **Huruf naik satu per satu:** judul dan nomor dipecah per huruf, naik dari bawah garis 0,4 detik dengan jeda 0,05 detik antarhuruf.
- **Sudut bulat** hanya untuk gambar cerita (40 px), kartu tumpukan (24 px), dan tombol pil.

## 3. Layar pembuka dan pindah halaman

| Peristiwa                  | Urutan                                                                                                                                                                          |
| -------------------------- | ------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Pertama kali membuka depan | Logo membesar 25% ke 100% (0,4 dtk) dan bergetar tiap 1,4 dtk, lalu lingkaran warna membuka dari tengah: utama 0,2 dtk, kedua 0,5 dtk, krem 0,7 dtk. Isi tampil sesudah 0,9 dtk |
| Klik tautan                | Tiga lingkaran membesar dari titik klik, masing-masing 0,8 dtk, mulai 0,05, 0,35, dan 0,55 dtk. Halaman berganti sesudah 0,66 dtk                                               |
| Halaman lanjutan terbuka   | Tiga lingkaran menutup ke tengah 0,5 dtk, dari krem ke kedua lalu utama                                                                                                         |

**Kursor:** titik 32 px di dalam lingkaran 96 px, warnanya kebalikan dari yang di bawahnya. Keduanya membesar 0,4 detik saat berada di atas tautan, dan lingkarannya menyusul titiknya.

Kurva yang dipakai: `cubic-bezier(.54,1.82,.81,1.06)` untuk muncul memantul, `cubic-bezier(.6,-.69,.59,1.02)` untuk menghilang, `cubic-bezier(.54,.32,.46,1.03)` untuk panel menu.

## 4. Menu

- **Layar pertama:** tautan mendatar 20 px putih di atas gradasi hitam. Tombol menu bulat dan logo kecil baru muncul sesudah layar pertama lewat.
- **Tombol menu:** bulat 80 px hitam di kanan atas (96 u di HP), jarak 40 px dari tepi, garis lingkaran tipis di dalamnya, dan dua garis yang menjadi silang.
- **Menu terbuka:** Dunia memenuhi layar dengan Tokoh acak di kiri. Panel kanan selebar 50% (53% di HP) berlatar putih 24% dan buram 4 px, masuk dari kanan 0,3 dtk. Tautannya 32 px, tampil bergiliran tiap 0,05 dtk. Pita Kabar ada di kiri bawah.

**Layar pertama di HP:** logo dan tulisan di kiri atas, tombol menu di kanan atas, pil di bawahnya, foto di tengah, kartu di kiri bawah, dan tombol gulir di kanan bawah. Tautan mendatar dan Kabar tidak tampil di sini.

## 5. Dunia dan Tokoh

| Unsur           | Ukuran dan gerak                                                                                                         |
| --------------- | ------------------------------------------------------------------------------------------------------------------------ |
| Dunia           | Tetap di belakang, setinggi `max(100vh, 72vw)`, berputar pada titik `50% 80vw`. Tepinya digelapkan bayangan dalam 200 px |
| Putaran         | −72° per Bagian, mengikuti gulir dari 75vh sampai 25vh sebelum Bagian habis, dengan kelambatan 0,5 dtk                   |
| Pembesaran      | 1 ke 2 kali saat meninggalkan layar pertama, dari 87,5vh sampai 50vh sebelum habis                                       |
| Foto utama      | `max(63vh, 34%)` lebar, `max(90vh, 48vw)` tinggi, di tengah. Memudar antara 83,5vh dan 60vh sebelum habis                |
| Isi layar depan | Naik 50vh dan memudar antara 88,5vh dan 65vh sebelum habis                                                               |
| Tokoh Bagian    | Menempel di sudut bawah, bergantian kiri dan kanan, tinggi sampai 85vh                                                   |
| Tokoh masuk     | Dari samping 12 sampai 50% dan transparan, 60vh sampai 20vh sebelum Bagian sebelumnya habis                              |
| Tokoh keluar    | Bergeser 12 sampai 25% dan memudar, 80vh sampai 40vh sebelum Bagiannya habis                                             |

Di HP, Dunia berputar 0°, 18°, −72°, −144°, −216°, lalu −360°. Tokoh berganti dengan transisi 0,5 dtk begitu Bagiannya aktif, tidak mengikuti gulir.

## 6. Penanda Bagian dan tombol gulir

- **Kiri bawah:** nomor 44 px, garis tegak, jumlah Bagian 20 px pada 40% terang dengan tulisan kecil SECTION, judul bahasa aktif 16 px, lalu judul Inggris 58 px. Di HP nomornya 60 u dan judulnya 70 u.
- **Kanan bawah:** tombol bulat 120 px (144 u di HP) berisi Scroll Down dan panah. Lingkarannya tergambar ulang tiap 4 dtk. Di penutup teksnya berganti huruf demi huruf menjadi To Top.

Keduanya diam di tempat dan hanya isinya yang berganti.

## 7. Empat Tata letak

Setiap Bagian setinggi minimal satu layar, berjarak 160 px di atas dan bawah (216 u dan 288 u di HP). Isi dianimasikan saat masuk 20% tengah layar.

| Tata letak     | Susunan                                                                                                                                                                                  | Muncul                                             |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- | -------------------------------------------------- |
| Daftar         | Kolom 800 px di kanan. Tiap baris: tanggal 96 px berlatar krem, judul paling banyak dua baris, gambar persegi 96 px. Lingkaran bertulisan di sudut kiri atas, tombol pil di bawah        | Memudar, jeda 0,1 dtk per baris                    |
| Cerita         | Lebar 1120 px. Gambar 600 px bersudut bulat di kanan atas, teks 20 px tebal bertumpuk di atasnya. Tiap baris berlatar putih, kata penting berstabilo                                     | Gambar membesar dari 60%, teks naik 25% per alinea |
| Tumpukan kartu | Kartu 480 px putih bersudut 24 px di tengah. Isinya gambar 16:9, nomor 44 px, garis tegak, dan judul 20 px. Kartu lain mengintip miring 2° di belakang, digeser dengan jari atau tetikus | Seluruh tumpukan membesar dari 60%                 |
| Pita poster    | Kolom 400 px berwarna poster, setinggi 320 px, bergeser mendatar selama digulir. Nomor dan nama ditulis tegak di kiri, poster 240 px miring ke belakang. Saat disorot, poster naik 80 px | Kolom naik 25% bergiliran tiap 0,1 dtk             |

Yang dipakai di sini: Tokoh berdiri di sisi yang tidak dipakai isinya, yaitu kiri untuk daftar dan kartu, kanan untuk cerita dan poster. Nomor dan judul Bagian diberi garis tepi gelap, karena isi yang putih lewat di belakangnya. Warna aksen dipasang di unsur yang memakainya, bukan di seluruh halaman, supaya gulirnya tetap lancar.

Di HP, pita poster menjadi tangga: tiap poster selebar 614 u dan bergantian rata kiri dan kanan, masuk dari sisinya masing-masing. Daftar menempel ke tepi kanan layar.

## 8. Penutup

Satu layar penuh. Di tengah ada lingkaran bertulisan 320 px yang berputar 32 detik sekali. Tautan bagikan di kiri tengah, keterangan sumber di tengah bawah, tombol To Top di kanan bawah. Kembali ke atas menutup layar dengan gambar Dunia supaya putarannya tidak terlihat mundur.

## 9. Halaman lanjutan

Latar krem, isi di atas pita putih selebar layar bergaris atas dan bawah.

| Bagian halaman     | Susunan                                                                                                                                                                                                                |
| ------------------ | ---------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Menu               | Pita putih, tautan 20 px, halaman aktif berstabilo. Logo dan tombol menu bulat muncul sesudah pita ini lewat                                                                                                           |
| Kepala             | Jarak atas 80 px. Logo 200 px, lalu nomor halaman 44 px, jumlah halaman, judul kecil, dan judul Inggris 58 px. Tiga baris kecil di kanan                                                                               |
| Pilihan jenis      | Pita putih, pilihan aktif berlatar hitam                                                                                                                                                                               |
| Daftar Kabar       | Baris yang sama dengan Tata letak Daftar, selebar halaman. Nomor halaman berupa lingkaran 40 px                                                                                                                        |
| Kisi poster        | Dua kolom berwarna setinggi 400 px tanpa jarak. Kotak ganjil terakhir berupa putih dengan satu garis miring                                                                                                            |
| Detail poster      | Latar penuh warna poster. Gambar di kiri 33%, teks di kotak putih dengan empat siku di sudutnya, fakta di kertas miring 1,25°. Tombol tutup, sebelum, dan sesudah berupa kotak hitam 80 px yang menempel di tepi layar |
| Pita teks berjalan | Tinggi 80 px, bergerak 50 px per detik, sebagai pemisah antarbagian                                                                                                                                                    |
| Kisi gambar        | Dua kolom untuk video dan tautan, empat kolom untuk galeri. Jadi satu dan dua kolom di HP                                                                                                                              |
| Fakta              | Label rata kanan 6 sampai 11 huruf dengan aksen bergantian, isi di kanannya. Judul kecil berstabilo, dibingkai garis 1 px                                                                                              |
| Artikel            | Tanggal beraksen, judul 20 px, garis, lalu isi dengan jarak baris 2                                                                                                                                                    |

Isi kisi poster: nomor dan nama tegak selebar 120 px, lalu poster 330 px yang miring paling jauh 1,25° dan terpotong di tepi bawah kotaknya. Saat disorot, posternya naik 80 px melewati tepi atas. Di halaman detail kisinya tiga kolom setinggi 280 px. Di HP, kisi di daftar menjadi tangga selebar 614 u, dan kisi di detail menjadi dua kolom.

Jendela gambar: latar putih 85% dan buram 8 px, gambar sebesar layar, tombol tutup bulat putih di kanan atas.

Yang dipakai di sini:

- Poster berisi gambar mendatar dengan peran dan ringkasan di bawahnya, karena gambar proyek berupa tangkapan layar.
- Bingkai foto di halaman detail memuat tiga gambar bersusun, supaya setinggi satu tokoh di mono. Lebarnya 36%.
- Sisa tempat di kisi diisi satu kotak putih bergaris miring, berapa pun sisanya.
- Logo dan pilihan bahasa ada di kiri atas halaman detail. Mono tidak punya keduanya di sana.
- Gerak pembuka halaman menunggu lingkaran warna mulai membuka.

## 10. Yang sengaja dibuat berbeda

- Kursor asli tetap terlihat di bawah kursor khusus.
- Fokus keyboard tetap terlihat. Mono menghilangkannya.
- Gambar boleh disalin dan tautan boleh dibuka di tab baru.
- Lebar layar yang berubah tidak memuat ulang halaman.
- Tidak ada jendela yang terbuka sendiri saat halaman dimuat.
- Gerak berhenti bila pengunjung mematikan animasi di perangkatnya.
