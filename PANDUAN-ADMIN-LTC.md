# 🔐 Panduan Sistem Admin LTC

## Kredensial Login Admin

```
Email: admin@ltc.or.id
Password: admin123
```

## 📁 Struktur Folder Upload

Semua file (gambar, PDF, dokumen) disimpan di:
```
public/uploads/YYYY/MM/nama-file.ext
```

Contoh:
```
public/uploads/2024/04/kegiatan-1.jpg
public/uploads/2024/05/laporan.pdf
public/uploads/2024/06/dokumen.docx
```

## 🎨 Fitur Website (Seperti jaff-market.com)

### Frontend (Public)
1. **Homepage** - Hero section + Grid berita
2. **Galeri** - Semua gambar dari folder uploads
3. **Dokumen** - Semua PDF/DOC dari folder uploads
4. **Berita** - Artikel/kegiatan yayasan

### Backend (Admin Only)
1. **Dashboard** - Statistik dan overview
2. **Kelola Berita** - Create, Read, Update, Delete artikel
3. **Upload Media** - Upload gambar, PDF, dokumen
4. **Galeri** - Lihat dan hapus gambar
5. **Dokumen** - Lihat dan hapus file PDF/DOC

## 🚀 Cara Akses

### Public Area
- Homepage: `http://localhost:8000`
- Galeri: `http://localhost:8000/galeri`
- Dokumen: `http://localhost:8000/dokumen`

### Admin Area
- Login: `http://localhost:8000/admin/login`
- Dashboard: `http://localhost:8000/admin/dashboard`
- Kelola Berita: `http://localhost:8000/admin/posts`
- Upload Media: `http://localhost:8000/admin/media`

## 📝 Fitur Admin

### 1. Kelola Berita/Kegiatan
- ✅ Tambah berita baru
- ✅ Edit berita
- ✅ Hapus berita
- ✅ Upload gambar featured
- ✅ WYSIWYG editor untuk konten

### 2. Upload Media
- ✅ Upload gambar (JPG, PNG, GIF, WEBP)
- ✅ Upload PDF
- ✅ Upload dokumen (DOC, DOCX, XLS, XLSX)
- ✅ Otomatis tersimpan di folder uploads/YYYY/MM/

### 3. Galeri
- ✅ Lihat semua gambar
- ✅ Hapus gambar
- ✅ Filter berdasarkan tanggal
- ✅ Lightbox untuk preview

### 4. Dokumen
- ✅ Lihat semua PDF/DOC
- ✅ Download file
- ✅ Hapus file
- ✅ Info ukuran file

## 🔒 Keamanan

- ✅ Hanya admin yang bisa login
- ✅ Middleware proteksi untuk semua route admin
- ✅ Session management
- ✅ CSRF protection
- ✅ Password hashing

## 🎨 Desain (Inspired by jaff-market.com)

### Style Guide
- **Font**: Playfair Display (Heading), Inter (Body)
- **Colors**: Black (#000), White (#FFF), Gray (#F5F5F5)
- **Layout**: Minimalis, Clean, High-contrast
- **Grid**: Masonry-style untuk galeri
- **Typography**: Bold, Large headings

### Components
- ✅ Navigation bar (fixed, backdrop blur)
- ✅ Hero section (large typography)
- ✅ Grid layout (responsive)
- ✅ Card components
- ✅ Modal/Lightbox
- ✅ Form styling
- ✅ Button states

## 📦 File yang Sudah Dibuat

### Controllers
- `HomeController.php` - Frontend homepage, galeri, dokumen
- `Admin/AuthController.php` - Login/logout admin
- `Admin/DashboardController.php` - Dashboard admin
- `Admin/PostController.php` - CRUD berita
- `Admin/MediaController.php` - Upload & manage media

### Middleware
- `AdminMiddleware.php` - Proteksi admin area

### Views
- `welcome.blade.php` - Homepage
- `gallery.blade.php` - Halaman galeri
- `documents.blade.php` - Halaman dokumen
- `admin/login.blade.php` - Login admin
- `admin/dashboard.blade.php` - Dashboard
- `admin/posts/*` - CRUD berita
- `admin/media/*` - Upload media

### Routes
- Public routes (/, /galeri, /dokumen)
- Admin routes (/admin/*)

## 🛠️ Cara Menggunakan

### Upload Gambar Baru
1. Login sebagai admin
2. Klik "Upload Media"
3. Pilih file gambar
4. Klik "Upload"
5. Gambar otomatis muncul di galeri

### Tambah Berita Baru
1. Login sebagai admin
2. Klik "Kelola Berita"
3. Klik "Tambah Baru"
4. Isi judul, konten, upload gambar
5. Klik "Publish"

### Upload Dokumen/PDF
1. Login sebagai admin
2. Klik "Upload Media"
3. Pilih file PDF/DOC
4. Klik "Upload"
5. File otomatis muncul di halaman dokumen

## 🔄 Update Sistem

Jika ada perubahan, jalankan:
```bash
php artisan config:clear
php artisan cache:clear
php artisan view:clear
```

## 📞 Support

Jika ada masalah, cek:
1. Log Laravel: `storage/logs/laravel.log`
2. Permission folder uploads: harus writable
3. Database connection di `.env`

---

**Dibuat untuk Yayasan LTC** 🎓
