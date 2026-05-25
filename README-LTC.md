# Website Yayasan LTC - Laravel

Website minimalis untuk Yayasan Lembaga Transformasi Cerdas dengan estetika clean dan high-contrast.

## 🎨 Fitur Desain

- **Minimalis & Clean**: Desain hitam-putih-abu-abu yang elegan
- **Typography**: Playfair Display untuk heading, Inter untuk body text
- **Responsive**: Mobile-first design dengan Tailwind CSS
- **Smooth Animations**: Hover effects dan fade-in animations

## 📁 Struktur File

### Backend
- `app/Http/Controllers/HomeController.php` - Controller utama untuk homepage
- `app/Helpers/ImageHelper.php` - Helper untuk menangani gambar WordPress
- `routes/web.php` - Route definition

### Frontend
- `resources/views/welcome.blade.php` - Homepage dengan hero section dan grid berita

## 🔧 Cara Kerja

### 1. Database WordPress
Controller mengambil data dari tabel `wp_posts` dengan kondisi:
- `post_status = 'publish'`
- `post_type = 'post'`
- Diurutkan berdasarkan `post_date` descending
- Limit 6 artikel terbaru

### 2. Gambar Featured
Sistem mengambil gambar featured dari:
1. WordPress postmeta (`_thumbnail_id`)
2. Jika tidak ada, ekstrak gambar pertama dari konten
3. Fallback ke placeholder jika tidak ada gambar

### 3. Path Gambar
Helper `ImageHelper` mengkonversi URL WordPress:
```
http://localhost/wp-content/uploads/2024/04/image.jpg
↓
/uploads/2024/04/image.jpg
```

## 🚀 Cara Menjalankan

1. Pastikan database `db_ltc` sudah terkoneksi di `.env`
2. Jalankan server:
```bash
php artisan serve
```
3. Buka browser: `http://localhost:8000`

## 📸 Struktur Gambar

Semua gambar harus ada di folder:
```
public/uploads/YYYY/MM/nama-file.jpg
```

Contoh:
```
public/uploads/2024/04/berita-1.jpg
public/uploads/2024/05/artikel-2.jpg
```

## 🎯 Sections

### Hero Section
- Judul besar dengan font Playfair Display
- Tagline yayasan
- CTA button ke section berita

### Berita Section
- Featured article (artikel pertama) - layout besar
- Grid 3 kolom untuk artikel lainnya
- Hover effects pada gambar dan judul
- Tanggal publikasi dalam bahasa Indonesia

### Footer
- Informasi kontak
- Navigasi
- Social media links

## 🛠️ Customization

### Mengubah Jumlah Artikel
Edit di `HomeController.php`:
```php
->limit(6) // Ubah angka ini
```

### Mengubah Warna
Edit Tailwind classes di `welcome.blade.php`:
- `bg-black` → warna background
- `text-white` → warna teks
- `bg-gray-50` → warna section

### Menambah Font
Tambahkan di `<head>` section:
```html
<link href="https://fonts.googleapis.com/css2?family=Your+Font&display=swap" rel="stylesheet">
```

## 📝 Notes

- Semua gambar menggunakan lazy loading
- Fallback placeholder jika gambar tidak ditemukan
- Responsive breakpoints: mobile (default), md (768px), lg (1024px)
- Smooth scroll untuk navigasi internal

## 🐛 Troubleshooting

### Gambar tidak muncul?
1. Cek folder `public/uploads/` ada dan berisi gambar
2. Cek permission folder (harus readable)
3. Cek URL di database WordPress (`wp_posts.guid`)

### Artikel tidak muncul?
1. Cek koneksi database di `.env`
2. Pastikan ada artikel dengan `post_status = 'publish'`
3. Cek query di `HomeController.php`

### Error 500?
1. Jalankan `php artisan config:clear`
2. Jalankan `composer dump-autoload`
3. Cek log di `storage/logs/laravel.log`

---

**Dibuat dengan ❤️ untuk Yayasan LTC**
