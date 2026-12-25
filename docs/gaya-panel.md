# Gaya panel admin

Lampiran [PRD](PRD.md). Polanya diambil dari panel petugas Sipakainge, dengan warna dan font situs ini. Gayanya ada di `resources/css/panel.css`, komponennya di `resources/js/components/panel`.

## 1. Aturan

1. Satu halaman menjawab satu pertanyaan. Yang harus dikerjakan tampil paling atas.
2. Paling banyak satu tombol utama per layar.
3. Menu di atas, tanpa sidebar. Satu kolom, judul besar, garis tegas, sudut siku.
4. Yang jarang dibutuhkan dilipat. Cara kerja sistem tidak dijelaskan di layar.
5. Tidak ada kartu membulat, bayangan lembut, gradasi hias, ikon pemanis, atau angka statistik yang tidak dipakai untuk memutuskan sesuatu.
6. Merah hanya untuk menghapus dan mematikan. Tombol utama berwarna hitam.

## 2. Ukuran

| Unsur               | Nilai                                                  |
| ------------------- | ------------------------------------------------------ |
| Garis utama         | 1,5 px `#222`                                          |
| Garis antarbaris    | 1 px `#aaa48d`                                         |
| Sudut               | 0                                                      |
| Bayangan saat aktif | Geser 4 sampai 8 px tanpa buram, warna `#ffd79a`       |
| Jarak tepi          | `clamp(18px, 5vw, 96px)`                               |
| Judul halaman       | `clamp(36px, 5vw, 70px)`, tebal 800, jarak huruf rapat |
| Judul bagian        | `clamp(26px, 3.2vw, 38px)`                             |
| Teks                | 16 px, tebal 500. Label dan tombol 700 sampai 800      |
| Tombol dan isian    | Tinggi 52 px, menu dan kotak akun 48 px                |
| Lebar formulir      | Paling lebar 820 px                                    |

## 3. Kerangka halaman

| Urutan | Bagian     | Isi                                                                                                               |
| ------ | ---------- | ----------------------------------------------------------------------------------------------------------------- |
| 1      | Menu       | Menempel di atas, 88 px, putih. Logo, tautan 18 px dengan stabilo di halaman aktif, kotak akun di kanan           |
| 2      | Kepala     | Satu angka penting atau tautan kembali, judul besar, lalu tombol utama di kanan                                   |
| 3      | Saringan   | Pita putih 56 px: tab, pilihan, dan pencarian. Hanya di daftar yang bisa panjang, seperti Sertifikat, dan di Umum |
| 4      | Bagian isi | Berselang-seling krem dan putih, dipisah garis                                                                    |
| 5      | Kaki       | Satu baris kecil                                                                                                  |

## 4. Komponen

| Komponen       | Bentuk                                                                                                                                                     |
| -------------- | ---------------------------------------------------------------------------------------------------------------------------------------------------------- |
| Baris daftar   | Kolom kiri 210 px berisi label kecil dan nilai tebal, tengah berisi judul dan keterangan, kanan berisi status dan tombol                                   |
| Urutan         | Dua tombol panah 44 px. Layar langsung berubah, fokus tetap di tombolnya, dan posisi barunya dibacakan                                                     |
| Terjemahan     | Isian Inggris dan Jepang berdampingan di dalam lipatan, dengan hitungan yang sudah terisi                                                                  |
| Unggah foto    | Satu kotak putus-putus yang bisa diklik atau dijatuhi file. Pesan salah menyebut nama filenya                                                              |
| Kolom sejajar  | Satu kolom untuk tiap bahasa, bergaris di atasnya, misalnya di CV. Di HP bertumpuk                                                                         |
| Ukuran daratan | Lingkaran merah di atas gambar asli Dunia, diatur dengan penggeser                                                                                         |
| Satu gambar    | Pratinjau di kiri, kotak unggah dan tombol hapus di kanan. Dipakai Tokoh dan gambar isi Bagian                                                             |
| Status         | Kotak kecil bergaris. Draf putih, Terbit hitam, selalu dengan tulisan. Untuk Bagian: Tersembunyi dan Tampil                                                |
| Daftar kosong  | Kotak putus-putus dengan satu kalimat dan langkah berikutnya                                                                                               |
| Catatan        | Garis kiri 6 px                                                                                                                                            |
| Isian          | Label di atas, isian bergaris 1,5 px, pesan salah tepat di bawahnya                                                                                        |
| Pilihan pendek | Deretan kotak yang bisa diklik, bukan daftar turun, bila pilihannya lima atau kurang. Bila perlu, ada penjelasan kecil atau contoh warna di dalam kotaknya |
| Dialog         | `<dialog>` bawaan browser, judul berupa pertanyaan, tombol Batal dan satu tindakan. Menutup sendiri begitu server menjawab                                 |
| Lipatan        | `<details>` bawaan browser dengan tanda + dan −                                                                                                            |
| Nomor halaman  | Sepuluh isi per halaman                                                                                                                                    |
| Pesan singkat  | Kotak siku di sudut, hilang sendiri                                                                                                                        |
| Sedang memuat  | Garis tipis di tepi atas layar                                                                                                                             |
| Halaman galat  | Kode, satu kalimat, dan satu tombol pulang                                                                                                                 |
| Halaman masuk  | Layar dibagi dua: lambang besar di kiri, formulir di kanan. Di HP lambang ada di atas                                                                      |

## 5. Tulisan

- Judul menyebut isinya: "Keamanan", bukan "Pengaturan keamanan akun Anda".
- Tombol memakai kata kerja: Simpan, Terbitkan, Hapus proyek.
- Pesan salah menyebut cara memperbaikinya.
- Tanggal ditulis `25 Des 2026`, jam memakai WITA.

## 6. Keamanan yang selalu ikut

- Hanya nama, email, dan data yang dipakai layar itu yang dikirim ke browser.
- Menghapus selalu meminta konfirmasi dan menyebut nama yang dihapus.
- Kolom status tidak bisa diselipkan lewat formulir lain.
- Isian yang rusak menghasilkan pesan, bukan halaman galat.
- Meninggalkan formulir yang belum disimpan selalu ditanyakan dulu.
- Alamat yang tidak masuk akal menghasilkan 404.
- Mengganti kata sandi mengeluarkan perangkat lain.
