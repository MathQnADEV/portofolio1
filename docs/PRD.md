# PRD: Portofolio Shaquille

Situs pribadi di `shaq.work` yang menampilkan karya Shaquille dan buktinya. Isinya ia perbarui sendiri dari panel admin.

| Hal       | Isi                                                                                             |
| --------- | ----------------------------------------------------------------------------------------------- |
| Versi     | 1.0, 25 Desember 2026. Menggantikan `rancangan.md`                                              |
| Pembaca   | Shaquille dan siapa pun, termasuk agen AI, yang mengerjakan kodenya                             |
| Pekerjaan | Issue di `MathQnADEV/portofolio1`, satu milestone per tahap                                     |
| Istilah   | [GLOSSARY.md](../GLOSSARY.md). Kata bercetak kapital seperti Bagian dan Dunia diambil dari sana |
| Alasan    | [adr/](adr/)                                                                                    |

## 0. Cara memakai dokumen ini

Baca dokumen ini sampai habis sebelum mengerjakan issue apa pun. Sesudah itu, buka lampiran yang sesuai:

| Yang dikerjakan                      | Wajib dibaca juga              |
| ------------------------------------ | ------------------------------ |
| Halaman yang dilihat pengunjung      | [gaya-situs.md](gaya-situs.md) |
| Halaman masuk, panel admin, formulir | [gaya-panel.md](gaya-panel.md) |

- Bila kode atau issue berbeda dari PRD, **PRD yang berlaku**. Laporkan bedanya, jangan memilih diam-diam.
- Keputusan baru dari Shaquille dicatat di bagian 11 pada hari itu juga, lalu bagian yang terkena diubah.
- Yang belum diputuskan ada di bagian 12. Tanyakan, jangan ditebak.

## 1. Tujuan

Orang yang membuka situs ini tertarik pada karya Shaquille, lalu bisa memeriksa buktinya: situs yang berjalan, repo, sertifikat dengan Kredensial, dan pengumuman lomba.

Kaladipa adalah bagian dari cerita Shaquille, bukan jasa yang ditawarkan di sini.

Berhasil bila:

1. Pengunjung tahu siapa Shaquille dan apa karyanya dari layar pertama.
2. Setiap Proyek dan Prestasi punya bukti yang bisa dibuka.
3. Shaquille menambah Proyek, Sertifikat, atau Bagian tanpa menyentuh kode.

## 2. Aturan yang tidak boleh dilanggar

**Tampilan**

1. Situs publik mengikuti `mono-weekend.photo`: susunan, ukuran, dan waktu geraknya. Gambar, logo, font, dan kodenya tidak disalin.
2. Panel admin mengikuti panel petugas Sipakainge. Tidak ada sidebar, kartu membulat, atau tampilan bawaan starter kit.
3. Acuan dibaca sampai habis sebelum merancang. Bila ada yang belum dibaca, katakan.
4. Tidak ada ilustrasi yang digambar dengan kode. Gambar berasal dari Shaquille.
5. Semua teks memakai JetBrains Mono, dan huruf Jepang memakai M PLUS 1 Code.

**Data pribadi**

6. Nomor telepon tidak pernah tampil, termasuk di CV yang bisa diunduh.
7. Repo ini publik. `.env`, database, foto mentah, sertifikat asli, CV, dan gambar Dunia tidak masuk repo.
8. Isi Draf tidak pernah terkirim ke halaman publik, termasuk di data halaman yang tidak terlihat.
9. Tangkapan layar proyek klien memakai data contoh.
10. Data pribadi tidak dikirim ke layanan luar. Permintaan ke Enka.Network memakai nama klien umum.

**Kejujuran isi**

11. Hasil lomba, peran, dan tanggal ditulis sesuai bukti. Yang belum pasti ditandai Draf.
12. Terjemahan ditulis setara mutu profesional, bukan hasil mesin yang tidak diperiksa.

## 3. Pengguna

| Pengguna   | Bisa apa                                      | Masuk lewat                          |
| ---------- | --------------------------------------------- | ------------------------------------ |
| Pengunjung | Melihat isi yang Terbit dalam ID, EN, atau JP | `/`                                  |
| Shaquille  | Mengelola semua isi. Hanya ada satu akun      | `/admin`, tidak ditautkan dari situs |

## 4. Identitas

| Unsur        | Keputusan                                                                                                                              |
| ------------ | -------------------------------------------------------------------------------------------------------------------------------------- |
| Warna dasar  | Krem `#fafaeb`, hitam `#222`, putih `#fff`                                                                                             |
| Warna utama  | Merah bara `#b0381c`, dengan `#ffd79a` sebagai pasangan terangnya                                                                      |
| Aksen Bagian | Salju `#3c566e`/`#d3dfe8`, kuningan `#a3222b`/`#f0c36a`, bata `#9a4327`/`#9ed6d2`, daun `#2f6b3f`/`#f7b2cc`. Diambil dari gambar Dunia |
| Logo         | Stiker kanji 灼 saja. Nama lengkap tampil di bawahnya hanya di layar pertama                                                           |
| Nama di JP   | シャキール                                                                                                                             |
| Dunia        | Satu gambar melingkar gabungan lima suasana pilihan Shaquille. Diunggah dari panel admin                                               |
| Tokoh        | Foto asli di layar pertama, versi anime Shaquille di Bagian lain                                                                       |

## 5. Situs publik

### 5.1 Halaman depan

Dunia ada di belakang semua layar dan berputar 72° setiap pindah Bagian.

**Layar pertama:** kalimat pembuka dan logo di kiri, foto di tengah, tombol Unduh CV di kanan atas, Kabar yang disematkan di kanan tengah, Proyek unggulan di kiri bawah, dan tombol gulir di kanan bawah.

- Kata yang diapit tanda `*` di kalimat pembuka tampil berwarna.
- Kabar yang tampil hanya dua yang paling baru Terbit. Di HP dan tablet, Kabar terbaru ada di menu.
- Layar pembuka hanya tampil pada kunjungan pertama, paling lama 5 detik.
- Bila isinya belum ada, tempatnya kosong dan halamannya tetap terbaca.

| Bagian      | Tata letak     | Padanan di mono | Isi awal                                                        |
| ----------- | -------------- | --------------- | --------------------------------------------------------------- |
| 01 News     | Daftar         | News            | Kabar terbaru, tersusun sendiri                                 |
| 02 About    | Cerita         | Introduction    | Teks dari panel admin                                           |
| 03 Awards   | Tumpukan kartu | Story           | LKS Nasional, IDSECCONF, Sipakainge, BNSP                       |
| 04 Projects | Pita poster    | Character       | Jennae River Land, X-Property, EksporIn, Perpustakaan HMS FT-UH |

**Penutup:** logo dengan tulisan melingkar yang berputar, serta tautan email, LinkedIn, dan GitHub. Tidak ada formulir kontak. Tautan yang belum diisi di Profil tidak tampil.

**Isi Bagian**

- Semua sumber isi bisa tampil di semua Tata letak.
- Proyek menuju halamannya sendiri. Isi lain menuju bukti atau Kredensial di luar, sampai halaman lanjutannya ada.
- Bagian yang isinya punya halaman lanjutan diberi tombol Lihat semua.
- Tumpukan kartu digeser dengan tetikus, jari, tombol di bawahnya, atau tombol panah selama Bagiannya dilihat.
- Kartu dan poster tanpa gambar berisi tulisan besar di atas warna aksen.
- Teks About boleh memakai tanda `*` untuk stabilo.

Shaquille bisa menambah, mengurutkan, dan menyembunyikan Bagian, jadi angka dan jumlah Bagian dihitung dari data. Bagian Game memakai salah satu dari empat Tata letak itu.

### 5.2 Halaman lanjutan

Memakai kepala halaman mono: menu mendatar, nomor halaman, judul besar, dan judul kecil sesuai bahasa.

- Menunya sama dengan Bagian yang tampil di halaman depan, jadi judul dan nomornya ikut berubah bila Bagiannya diubah. Bagian yang sudah punya halaman menuju ke halamannya, dan yang belum menuju ke tempatnya di halaman depan.
- Halaman yang Bagiannya disembunyikan tetap ada di menu, di urutan paling belakang.

| Halaman       | Isi                                                                                                   |
| ------------- | ----------------------------------------------------------------------------------------------------- |
| Kabar         | Semua Kabar, dengan pilihan jenis dan nomor halaman                                                   |
| Proyek        | Kisi poster dua kolom. Detailnya berlatar warna poster, dengan panah ke proyek sebelum dan sesudahnya |
| Prestasi      | Prestasi dan Sertifikat dengan tanggal terbit, masa berlaku, dan Kredensial                           |
| Pengalaman    | Kaladipa, Telkom AI Center of Excellence, Multitech, dan GDGoC UNM                                    |
| Anime favorit | Judul, alasan, dan tautan ke situs resminya                                                           |
| Game          | Build game dari Genshin Impact dan game lain                                                          |

Halaman Proyek (`/{bahasa}/projects`) dan detailnya (`/{bahasa}/projects/{alamat}`):

- Proyek unggulan selalu di depan, di sini maupun di halaman depan. Sesudah itu mengikuti urutan dari panel.
- Tiga foto pertama tampil di samping ceritanya, dan sisanya di galeri. Foto yang diklik memenuhi layar, dan ditutup dengan tombol Escape, tombol silang, atau klik di luar foto.
- Tombol sesudah di Proyek terakhir kembali ke yang pertama.

### 5.3 Bahasa

Indonesia, Inggris, dan Jepang, masing-masing dengan alamat sendiri: `/id`, `/en`, dan `/ja`. Judul besar tetap berbahasa Inggris di semua bahasa.

- Alamat `/` hanya mengarahkan. Urutannya: bahasa yang terakhir dipilih dengan tombol, bahasa browser, lalu bahasa Inggris.
- Membuka tautan kiriman orang tidak mengubah pilihan. Yang diingat hanya klik di tombol ID, EN, atau JP.
- Tombol bahasa membuka halaman yang sama dan memuatnya penuh, karena font Jepang dan tanda bahasa ditulis server.
- Halaman galat mengikuti bahasa pengunjung. Panel admin selalu berbahasa Indonesia.
- Bila terjemahan sebuah isi kosong, yang tampil adalah versi Indonesia.

## 6. Panel admin

Satu akun di `/admin`, tanpa pendaftaran, dengan verifikasi dua langkah. Akun dibuat dan dipulihkan lewat terminal, jadi tidak ada formulir lupa sandi.

| Yang dikelola | Isian                                                                                |
| ------------- | ------------------------------------------------------------------------------------ |
| Proyek        | Nama, peran, tahun, cerita, foto, teknologi, tautan situs dan repo, tanda unggulan   |
| Sertifikat    | Nama, penerbit, tanggal, masa berlaku, Kredensial, gambar atau PDF                   |
| Prestasi      | Nama, hasil, penyelenggara, tahun, tim atau sendiri, bukti                           |
| Pengalaman    | Tempat, peran, masa kerja, cerita                                                    |
| Build game    | Disalin dari Enka.Network untuk Genshin Impact, atau diisi manual untuk game apa pun |
| Bagian        | Judul, Tata letak, isi, urutan, tampil atau tersembunyi, gambar Tokoh                |
| Umum          | Kalimat pembuka, teks About, kontak, file CV, gambar Dunia, anime favorit            |

Aturan yang berlaku untuk semua isi:

- Isi baru selalu Draf. Status diubah dengan tombol sendiri, tidak lewat formulir isi, dan waktu terbitnya disimpan untuk Kabar.
- Alamat Proyek dibuat dari namanya. Alamatnya mengikuti nama selama Draf, dan tetap sesudah Terbit supaya tautan yang sudah dibagikan tidak rusak.
- Proyek dan Prestasi baru tampil paling atas sampai urutannya diubah. Urutan diubah dengan tombol yang bisa dipakai dari keyboard. Sertifikat selalu urut dari tanggal terbit terbaru.
- Foto diunggah sesudah isinya tersimpan. Foto pertama menjadi sampul.
- Foto disimpan sebagai WebP dengan sisi terpanjang 1920 piksel. File aslinya, termasuk data lokasi pemotretan, tidak disimpan.

Aturan Sertifikat dan Prestasi:

- Pengunjung hanya mendapat gambar Sertifikat. PDF aslinya disimpan tertutup dan hanya bisa dibuka dari panel.
- Gambar untuk PDF dibuat otomatis dari halaman pertamanya, di browser admin. Gambarnya bisa diganti sendiri.
- Prestasi baru bisa Terbit bila punya bukti yang bisa dilihat pengunjung: tautan, atau Sertifikat yang sudah Terbit.
- Sertifikat yang menjadi satu-satunya bukti Prestasi yang Terbit tidak bisa dihapus atau dijadikan Draf.
- Sertifikat ditandai Kedaluwarsa sesudah hari terakhirnya lewat, menurut waktu Makassar.

Aturan Pengalaman dan menu Umum:

- Pengalaman selalu urut sendiri: yang masih berjalan paling atas, lalu yang paling baru selesai. Masa kerjanya dicatat per bulan.
- CV berupa PDF, satu untuk tiap bahasa, dengan alamat tetap `/{bahasa}/cv`. Bahasa yang belum punya CV memakai versi Inggris, lalu versi lain yang ada.
- CV yang memuat nomor telepon ditolak di browser admin sebelum diunggah. Bila PDF-nya hanya berisi gambar, Shaquille diminta memastikannya sendiri.
- Teks yang memuat nomor ponsel Indonesia ditolak di semua isi yang diterjemahkan.
- Gambar Dunia minimal 1200 piksel. Shaquille menandai ukuran daratannya dengan lingkaran, lalu sistem membuat versi 2800 piksel (paling besar 600 KB) dan 1400 piksel (paling besar 250 KB) dengan tepi yang diperluas.
- Gambar asli Dunia disimpan tertutup, supaya ukuran daratannya bisa diubah tanpa mengunggah ulang.
- Anime favorit tidak memakai gambar.

Aturan layar pertama:

- Foto diunggah di menu Umum, tab Profil. Harus PNG atau WebP berlatar transparan.
- Prestasi dan Sertifikat bisa disematkan sebagai Kabar. Proyek memakai tanda unggulan, dan yang tampil hanya unggulan teratas.
- Isi yang masih Draf tidak tampil, walau disematkan atau ditandai unggulan.

Aturan gambar Prestasi:

- Prestasi bisa punya gambar sendiri. Bila kosong, dipakai gambar Sertifikatnya yang sudah Terbit.

Aturan Bagian:

- Empat Bagian bawaan sudah ada sejak situs dipasang. Semuanya bisa diubah dan disembunyikan, tetapi tidak bisa dihapus. Sumber isinya tetap, dan About selalu memakai Cerita.
- Bagian baru tersembunyi dulu dan masuk di urutan paling bawah. Isinya dari Kabar, Proyek, Prestasi, atau Sertifikat, paling banyak 12 teratas, atau ditulis sendiri.
- Isi yang ditulis sendiri berupa judul, teks, tautan, dan gambar. Hanya judul yang wajib. Isi ini tidak punya status, jadi ikut tampil bersama Bagiannya.
- Yang mendapat nomor hanya Bagian yang ditampilkan dan punya isi yang bisa dilihat pengunjung. Bagian lain dilewati.
- Tokoh harus PNG atau WebP berlatar transparan. Tanpa Tokoh pun Bagiannya tetap tampil.
- Warna aksen dipilih dari empat aksen Bagian di atas, ditambah bara.

Profil, CV, dan Dunia langsung berlaku begitu disimpan. Isi lainnya berstatus Draf atau Terbit. Semua teks punya kolom terpisah untuk ID, EN, dan JP, dan hanya ID yang wajib. Tombol Terjemahkan ditunda (issue 15).

## 7. Peran di proyek awal

| Proyek                 | Peran                                           |
| ---------------------- | ----------------------------------------------- |
| Jennae River Land      | CTO Kaladipa, Lead Full-Stack Developer         |
| X-Property             | CTO Kaladipa, Full-Stack Developer              |
| EksporIn               | Full-Stack Developer, AI Connect Innovation Lab |
| Perpustakaan HMS FT-UH | Full-Stack Developer                            |

Sipakainge ditampilkan sebagai Prestasi: Peringkat 9, Top 10 finalis Makassar Hackathon 2026. LKS Nasional adalah peringkat 8 tahun 2023, sesuai dokumen hasilnya.

## 8. Teknis

- Laravel 13, Fortify, Inertia 3, React 19, TypeScript, Tailwind 4. SQLite di laptop, MySQL di Hostinger.
- GSAP dan Lenis dipakai untuk gerak halaman depan, di `lib/home-motion.ts`. Modul ini dimuat terpisah, dan tidak diunduh pengunjung yang mematikan animasi. Pustaka baru selalu ditanyakan dulu ke Shaquille.
- Font diunduh saat build dan disajikan dari server sendiri.
- Semua gambar disimpan lewat `App\Services\WebImages`, memakai `Image` bawaan Laravel dan pustaka `intervention/image`. Yang diterima JPG, PNG, dan WebP, paling besar 15 MB dan 6000 piksel per sisi.
- Gambar Dunia diolah `App\Services\WorldImage`, dan CV disimpan `App\Services\CvFiles`. Keduanya, beserta Profil, ada di satu baris yang diambil lewat `SiteProfile::current()`.
- `pdfjs-dist` hanya dimuat saat admin memilih PDF, tidak pernah di halaman pengunjung.
- Tindakan yang melanggar aturan isi ditolak dengan `App\Exceptions\ActionRefused`, dan pesannya tampil di halaman asal.
- Isi yang punya status memakai `App\Concerns\Publishable`, dan yang punya urutan memakai `App\Concerns\Sortable`. Halaman publik wajib mengambil isinya lewat `published()`.
- Isi yang punya satu gambar memakai `App\Concerns\HasImage`. Gambarnya diganti lewat `WebImages::replace()`, dan Bagian dihapus lewat `App\Services\Sections`.
- Isi sebuah Bagian disusun `App\Services\SectionContent::entries()`, dan tiap isinya berbentuk `App\Support\Entry`. Bagian yang isinya kosong tidak muncul di situs.
- Semua data halaman depan disusun `App\Services\HomePage`, dan Kabar disusun `App\Services\News`.
- Halaman lanjutan didaftarkan di `App\Enums\SitePage`, lalu masuk ke menu sendiri. Menu, nomor, dan penutupnya disusun `App\Services\SiteFrame`, dan tampilannya `components/site/page.tsx`.
- Data halaman Proyek disusun `App\Services\ProjectPages`.
- Lingkaran warna saat pindah halaman berlaku untuk semua tautan antarhalaman publik, tanpa perlu ditulis di tiap tautan. Lihat `components/site/page-transition.tsx`.
- Judul, deskripsi, dan gambar pratinjau tautan ditulis dari server.
- Halaman publik didaftarkan di grup `{locale}` di `routes/web.php`, dan komponennya di `pages/site`.
- Teks tetap ditulis di `lang/{id,en,ja}/site.php` dan dipanggil dengan `t('kunci')`. Tes gagal bila satu bahasa terlewat.
- Isi yang diterjemahkan disimpan di satu kolom JSON dengan `App\Support\TranslatedText`.
- Nama di kode berbahasa Inggris, kecuali istilah di GLOSSARY. Teks layar dan komentar berbahasa Indonesia.

**Pola server yang dipakai ulang dari Sipakainge**

| Pola                                                                  | Gunanya di sini                                        |
| --------------------------------------------------------------------- | ------------------------------------------------------ |
| Satu tempat yang menyusun data untuk pengunjung                       | Draf dan kolom internal tidak mungkin ikut terkirim    |
| Perubahan data lewat satu kelas layanan, di dalam transaksi           | Aturan yang sama berlaku dari formulir maupun terminal |
| Aturan yang ditolak kembali ke halaman asal dengan pesan jelas        | Shaquille tahu apa yang harus diperbaiki               |
| Halaman tampil dulu, data dari layanan luar menyusul                  | Enka.Network yang lambat tidak menahan halaman         |
| Hasil layanan luar disimpan, dan hasil lama dipakai saat layanan mati | Halaman Game tetap terisi                              |
| Tes menyisir semua rute dalam sebagai tamu                            | Rute baru yang lupa dikunci langsung ketahuan          |
| Header keamanan di semua jawaban                                      | Halaman tidak bisa disematkan di situs lain            |

## 9. Mutu

- **Aksesibilitas:** kontras WCAG AA, semua tombol bisa dicapai dengan keyboard, fokus terlihat, dan arti tidak hanya lewat warna.
- **Gerak:** pengunjung yang mematikan animasi melihat Dunia diam dan semua isi langsung tampil.
- **HP:** diuji di lebar 375 piksel, satu kolom, tanpa geser mendatar.
- **Kecepatan:** isi terbesar tampil dalam 2,5 detik di jaringan 4G. Pustaka gerak hanya dimuat di halaman yang memakainya.

Sebuah issue selesai bila semua syaratnya dicentang, tes, Larastan, Pint, TypeScript, dan `vp check` bersih, hasilnya dilihat langsung di browser ukuran desktop dan HP, dan dibandingkan dengan acuannya.

## 10. Cara kerja

1. Satu issue, satu branch `feature/<nomor>-<nama>`, satu PR. Shaquille yang menggabungkan.
2. Pesan commit berbahasa Indonesia dengan awalan `feat:`, `fix:`, `docs:`, atau `chore:`, tanpa penanda AI.
3. Kunci API dan kata sandi hanya diketik Shaquille sendiri di `.env` atau terminal.

| Tahap | Isi                                       | Issue              |
| ----- | ----------------------------------------- | ------------------ |
| 1     | Data dan panel admin                      | 1 sampai 7, 17, 20 |
| 2     | Halaman depan beserta geraknya            | 8, 9               |
| 3     | Halaman lanjutan                          | 10, 11, 18         |
| 4     | Isi awal dan pemeriksaan                  | 12, 13             |
| 5     | Rilis ke Hostinger dan pindah `shaq.work` | 14                 |

**Di luar lingkup:** pendaftaran akun, lebih dari satu admin, formulir kontak, komentar pengunjung, blog, dan penawaran jasa Kaladipa.

## 11. Catatan keputusan

Semua tanggal di bawah adalah 25 Desember 2026.

| #   | Keputusan Shaquille                                                          | Akibatnya                                          |
| --- | ---------------------------------------------------------------------------- | -------------------------------------------------- |
| 1   | Situs untuk menarik orang pada karyanya sendiri, bukan jualan jasa           | Kaladipa tampil sebagai cerita                     |
| 2   | Persis gaya mono, kecuali fontnya JetBrains Mono                             | Ukuran dan waktu gerak diukur, bukan dikira-kira   |
| 3   | Tiga bahasa: ID, EN, JP                                                      | Kolom terpisah untuk tiap bahasa                   |
| 4   | Bagian bisa ditambah dari panel, bentuknya sama seperti mono                 | Hanya ada empat Tata letak                         |
| 5   | Logo kanji 灼 tanpa tulisan SHAQ                                             | Nama lengkap di bawah logo, hanya di layar pertama |
| 6   | Ungu dibatalkan karena bertabrakan dengan gambar Dunia, diganti merah bara   | Warna baru selalu dicoba di atas gambar Dunia      |
| 7   | Dunia yang digambar dengan kode ditolak karena terlihat buatan AI            | Dipakai gambar pilihan Shaquille                   |
| 8   | Issue dibuat sebelum mulai mengerjakan                                       | Lihat bagian 10                                    |
| 9   | Ada tempat untuk game, dari Enka.Network atau diisi sendiri                  | Issue 17 dan 18                                    |
| 10  | Panel admin bawaan starter kit ditolak, harus seperti Sipakainge             | Issue 20 dan [gaya-panel.md](gaya-panel.md)        |
| 11  | Acuan harus dibaca total, dan hasilnya ditulis di PRD                        | Dokumen ini dan kedua lampirannya                  |
| 12  | Pustaka `intervention/image` boleh dipasang untuk mengolah foto              | Dipakai semua unggahan gambar                      |
| 13  | Pustaka `pdfjs-dist` boleh dipasang untuk membuat gambar dari PDF Sertifikat | Cukup memilih PDF, gambarnya jadi sendiri          |
| 14  | Prestasi yang buktinya hanya tautan memakai gambar yang diunggah sendiri     | Prestasi punya tempat unggah gambar di panel       |

## 12. Belum diputuskan

| Hal                                                                                            | Dibutuhkan untuk |
| ---------------------------------------------------------------------------------------------- | ---------------- |
| Gambar Dunia untuk versi publik, karena gambar sekarang memuat karakter anime milik pihak lain | Issue 14         |
| Empat gambar Tokoh versi anime                                                                 | Issue 9          |
| Apakah pengunjung boleh mengunduh PDF asli Sertifikat. Sementara ini tidak                     | Issue 11         |
| File sertifikat BNSP dan IDSECCONF                                                             | Issue 12         |
| UID Genshin Impact                                                                             | Issue 17         |
