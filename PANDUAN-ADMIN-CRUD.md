# Panduan Admin - Sistem CRUD Program & Kolom

## 🔐 Login ke Admin Panel

1. Buka browser dan akses: `http://your-domain.com/admin/login`
2. Masukkan email dan password admin
3. Klik "Login"

## 📋 Dashboard

Setelah login, Anda akan melihat dashboard dengan:
- **Statistik Program**: Jumlah total program
- **Statistik Kolom**: Jumlah total kolom artikel
- Menu navigasi di sidebar kiri

## 🎯 Mengelola Program

### Melihat Daftar Program
1. Klik menu **"Program"** di sidebar
2. Anda akan melihat tabel dengan semua program
3. Informasi yang ditampilkan:
   - Urutan
   - Gambar
   - Judul (Indonesia & English)
   - Deskripsi
   - Status (Aktif/Nonaktif)

### Menambah Program Baru
1. Di halaman daftar program, klik tombol **"Tambah Program"**
2. Isi form:
   - **Judul (Indonesia)** - Wajib diisi
   - **Judul (English)** - Opsional
   - **Deskripsi (Indonesia)** - Wajib diisi
   - **Deskripsi (English)** - Opsional
   - **URL Gambar** - Opsional (contoh: `/uploads/2024/04/image.jpg`)
   - **Urutan** - Wajib diisi (angka, semakin kecil tampil lebih dulu)
   - **Program Aktif** - Centang untuk menampilkan di website
3. Klik **"Simpan Program"**

### Mengedit Program
1. Di halaman daftar program, klik ikon **pensil** (edit) pada program yang ingin diubah
2. Ubah data yang diperlukan
3. Klik **"Update Program"**

### Menghapus Program
1. Di halaman daftar program, klik ikon **tempat sampah** (delete) pada program yang ingin dihapus
2. Konfirmasi penghapusan
3. Program akan dihapus dari database

## 📰 Mengelola Kolom

### Melihat Daftar Kolom
1. Klik menu **"Kolom"** di sidebar
2. Anda akan melihat tabel dengan semua kolom artikel
3. Informasi yang ditampilkan:
   - Gambar
   - Judul
   - Excerpt (ringkasan)
   - Tanggal publish
   - Status (Aktif/Nonaktif)

### Menambah Kolom Baru
1. Di halaman daftar kolom, klik tombol **"Tambah Kolom"**
2. Isi form:
   - **Judul** - Wajib diisi
   - **Slug (URL)** - Opsional (otomatis dibuat dari judul jika kosong)
   - **Excerpt (Ringkasan)** - Wajib diisi (ditampilkan di halaman utama)
   - **Konten Lengkap** - Wajib diisi (gunakan HTML untuk formatting)
   - **URL Gambar** - Opsional (contoh: `/uploads/2024/04/image.jpg`)
   - **Tanggal Publish** - Wajib diisi
   - **Kolom Aktif** - Centang untuk menampilkan di website
3. Klik **"Simpan Kolom"**

### Mengedit Kolom
1. Di halaman daftar kolom, klik ikon **pensil** (edit) pada kolom yang ingin diubah
2. Ubah data yang diperlukan
3. Klik **"Update Kolom"**

### Menghapus Kolom
1. Di halaman daftar kolom, klik ikon **tempat sampah** (delete) pada kolom yang ingin dihapus
2. Konfirmasi penghapusan
3. Kolom akan dihapus dari database

## 💡 Tips Penggunaan

### Untuk Program:
- **Urutan**: Gunakan angka 1, 2, 3, 4 untuk mengurutkan tampilan di website
- **Gambar**: Gunakan path relatif seperti `/uploads/2024/04/image.jpg` atau URL lengkap
- **Bilingual**: Isi versi English jika ingin mendukung dua bahasa
- **Status**: Hanya program dengan status "Aktif" yang tampil di website

### Untuk Kolom:
- **Slug**: Akan otomatis dibuat dari judul (contoh: "Perjalanan LTC" → "perjalanan-ltc")
- **Excerpt**: Buat ringkasan menarik, maksimal 2-3 kalimat
- **Konten**: Gunakan HTML untuk formatting:
  ```html
  <p>Paragraf teks</p>
  <h2>Judul Bagian</h2>
  <ul>
    <li>Item list 1</li>
    <li>Item list 2</li>
  </ul>
  <strong>Teks tebal</strong>
  <em>Teks miring</em>
  ```
- **Tanggal**: Pilih tanggal publish yang sesuai
- **Status**: Hanya kolom dengan status "Aktif" yang tampil di website

## 🌐 Melihat Hasil di Website

### Program
- Program yang aktif akan tampil di halaman utama
- Bagian "Program Kami"
- Layout 2x2 grid (4 program)
- Urut berdasarkan field "order"

### Kolom
- Kolom yang aktif akan tampil di halaman utama
- Bagian "Kolom"
- Menampilkan gambar, judul, dan excerpt
- Klik "Baca Selengkapnya" untuk membuka halaman detail
- URL: `http://your-domain.com/kolom/slug-kolom`

## ⚠️ Catatan Penting

1. **Backup Data**: Selalu backup database sebelum menghapus data penting
2. **Gambar**: Pastikan gambar sudah diupload ke folder `/public/uploads/` sebelum menggunakan path-nya
3. **HTML**: Hati-hati saat menulis HTML di konten kolom, pastikan tag dibuka dan ditutup dengan benar
4. **Slug Unik**: Setiap kolom harus memiliki slug yang unik
5. **Validasi**: Sistem akan menampilkan pesan error jika ada field yang tidak valid

## 🆘 Troubleshooting

### Program tidak tampil di website
- Pastikan status "Aktif" dicentang
- Periksa field "order" sudah diisi
- Refresh halaman website (Ctrl+F5)

### Kolom tidak tampil di website
- Pastikan status "Aktif" dicentang
- Periksa tanggal publish sudah diisi
- Refresh halaman website (Ctrl+F5)

### Gambar tidak muncul
- Periksa path gambar sudah benar
- Pastikan file gambar ada di folder `/public/uploads/`
- Coba gunakan URL lengkap (http://...)

### Error saat menyimpan
- Periksa semua field wajib sudah diisi
- Pastikan format tanggal benar
- Periksa koneksi internet

## 📞 Kontak Support

Jika mengalami masalah atau butuh bantuan:
- Email: admin@ltc.or.id
- Dokumentasi lengkap: Lihat file `CRUD-COMPLETION-SUMMARY.md`

---

**Versi:** 1.0
**Terakhir Diupdate:** 6 Mei 2026
**Sistem:** LTC Indonesia Admin Panel
