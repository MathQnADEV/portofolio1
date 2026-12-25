# Isi portofolio dikelola lewat panel admin Laravel

Proyek dan sertifikat akan terus bertambah, dan Shaquille ingin menambahkannya sendiri (foto, kredensial, tautan, bahkan bagian baru) tanpa mengubah kode. Karena itu situs ini memakai Laravel, Inertia, dan React dengan database dan panel admin, bukan situs statis yang isinya ditulis di file.

## Considered Options

- **Situs statis di Vercel**: lebih ringan dan domain `shaq.work` sudah ada di sana, tetapi setiap sertifikat baru berarti mengubah kode lalu deploy ulang.

## Consequences

- Situs ditaruh di Hostinger, yang menjalankan PHP 8.4. Saat rilis, `shaq.work` diarahkan keluar dari Vercel dan menggantikan situs lama.
- Ada halaman login yang harus diamankan, dan gambar unggahan perlu ikut dicadangkan.
