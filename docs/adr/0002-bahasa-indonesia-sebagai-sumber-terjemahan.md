# Bahasa Indonesia adalah sumber, EN dan JP hasil terjemahan yang diperiksa

Situs tampil dalam bahasa Indonesia, Inggris, dan Jepang. Shaquille hanya menulis versi Indonesia. Tombol "Terjemahkan" di panel admin mengisi versi Inggris dan Jepang lewat Gemini, lalu ia memeriksanya sebelum terbit, karena menulis setiap isi tiga kali akan membuat situs jarang diperbarui.

## Considered Options

- **Menulis ketiga bahasa sendiri**: paling akurat, tetapi tiga kali kerja untuk setiap proyek dan sertifikat.
- **Menerjemahkan otomatis saat halaman dibuka**: tanpa kerja tambahan, tetapi kesalahan terjemahan tampil tanpa pernah diperiksa.

## Consequences

- Tombol "Terjemahkan" ditunda. Isi awal diterjemahkan langsung saat pembangunan, dan setelah itu kolom Inggris dan Jepang diisi manual di panel admin.
- Terjemahan disimpan bersama isinya. Bila kosong, yang tampil adalah versi Indonesia.
- Judul besar tiap bagian tetap berbahasa Inggris di semua bahasa.
