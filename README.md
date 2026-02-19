SISTEM MANAJEMEN SEPATU - CIBADUYUT SHOES

1. Deskripsi Project
Sistem Manajemen Sepatu adalah sebuah website sederhana berbasis HTML, CSS, dan Bootstrap yang digunakan untuk menampilkan informasi sepatu seperti daftar produk, stok, kategori, serta form input data sepatu.
2. Teknologi yang Digunakan
- HTML5
- CSS3
- Bootstrap 5.3.2
3. Struktur Folder Project
Struktur folder dalam project ini adalah sebagai berikut:
project-folder/
index.html
css/style.css
assets/ background.jpg/ NIKE_P_6000.jpg/ AIR_FORCE_1.jpg AIR_JORDAN_1_LOW.jpg
4. Alur Program / Alur Kode
Alur kerja program website ini berjalan secara statis. Browser akan membaca file HTML, kemudian memuat Bootstrap dan file CSS untuk tampilan.
4.1 Navbar
Navbar menampilkan judul brand “CIBADUYUT SHOES” dan menggunakan Bootstrap untuk tampilan responsif.

Contoh kode:
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
4.2 Hero Section
Hero section digunakan sebagai banner utama halaman yang menampilkan teks sambutan dan background gambar.

Background hero diatur melalui file CSS:
.hero {
    background-image: url("../assets/background.jpg");
}
4.3 Dashboard
Dashboard menampilkan ringkasan data:
- Total Produk
- Stok Tersedia
- Kategori

Card pada dashboard memiliki efek hover yang membuat tampilan membesar saat diarahkan mouse.
4.4 Daftar Sepatu
Bagian daftar sepatu menampilkan produk dalam bentuk card yang berisi:
- Gambar sepatu
- Nama sepatu
- Harga
- Stok
- Tombol Detail

Tombol Detail masih bersifat tampilan dan belum memiliki fungsi tambahan.
4.5 Form Tambah Sepatu
Form digunakan untuk memasukkan data sepatu baru seperti:
- Nama sepatu
- Harga
- Stok
- Kategori

Namun data belum tersimpan karena belum menggunakan database maupun JavaScript.
4.6 Footer
Footer menampilkan informasi penutup dan hak cipta.

Contoh kode:
<footer class="bg-dark text-white text-center py-3">
5. Cara Menjalankan Project
1. Download atau clone repository ini.
2. Pastikan struktur folder sesuai (css dan assets berada di tempat yang benar).
3. Buka file index.html menggunakan browser (Chrome, Edge, Firefox, dll).
4. Website akan langsung tampil tanpa instalasi tambahan.
6. Catatan Pengembangan
Project ini masih berupa tampilan UI (frontend-only). Untuk pengembangan lebih lanjut dapat ditambahkan:
- JavaScript agar form dapat menambah data secara dinamis
- Halaman detail produk sepatu
- CRUD (Create, Read, Update, Delete)
- Backend seperti PHP/MySQL atau Node.js
- Database untuk penyimpanan data sepatu
7. Author
Project ini dibuat untuk latihan dan pembelajaran sistem manajemen sepatu berbasis web.
