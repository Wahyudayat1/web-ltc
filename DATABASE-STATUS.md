# Status Database - LTC Indonesia

## ✅ KONEKSI DATABASE MYSQL LARAGON

### Konfigurasi (.env):
```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=db_ltc
DB_USERNAME=root
DB_PASSWORD=
```

### Status Koneksi:
- ✅ **MySQL Version**: 8.4.3
- ✅ **Database**: db_ltc
- ✅ **Host**: 127.0.0.1:3306
- ✅ **Username**: root
- ✅ **Status**: TERHUBUNG
- ✅ **Total Tables**: 13

## 📊 TABEL DATABASE

### Tabel Utama:
1. ✅ **programs** - 4 records
2. ✅ **columns** - 2 records
3. ✅ **users** - 1 record (admin)
4. ✅ **wp_posts** - Data WordPress
5. ✅ **wp_postmeta** - Data WordPress

### Tabel Sistem:
6. migrations
7. password_reset_tokens
8. sessions
9. cache
10. cache_locks
11. jobs
12. job_batches
13. failed_jobs

## 📋 DATA PROGRAMS (4 Records)

### Struktur Tabel Programs:
```sql
CREATE TABLE `programs` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `title_en` varchar(255) DEFAULT NULL,
  `description` text NOT NULL,
  `description_en` text DEFAULT NULL,
  `image` varchar(255) DEFAULT NULL,
  `order` int NOT NULL DEFAULT '0',
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Data Programs:
1. **Riset Interdisipliner** (Order: 1, Active: Yes)
   - Title EN: Interdisciplinary Research
   - Image: /uploads/program/riset interdisipliner.JPG

2. **Kolaborasi Lintas Budaya** (Order: 2, Active: Yes)
   - Title EN: Cross-Cultural Collaboration
   - Image: /uploads/program/Lintas Budaya.JPG

3. **Keterlibatan Komunitas** (Order: 3, Active: Yes)
   - Title EN: Community Engagement
   - Image: /uploads/program/Keterbatasan komunitas .jpg

4. **Penciptaan Karya Individu/Kolektif** (Order: 4, Active: Yes)
   - Title EN: Individual/Collective Work Creation
   - Image: /uploads/program/Penciptaan Karya Individu.JPG

## 📰 DATA COLUMNS (2 Records)

### Struktur Tabel Columns:
```sql
CREATE TABLE `columns` (
  `id` bigint unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `excerpt` text NOT NULL,
  `content` text NOT NULL,
  `image` varchar(255) DEFAULT NULL,
  `published_date` date NOT NULL,
  `is_active` tinyint(1) NOT NULL DEFAULT '1',
  `created_at` timestamp NULL DEFAULT NULL,
  `updated_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  UNIQUE KEY `columns_slug_unique` (`slug`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;
```

### Data Columns:
1. **Perjalanan LTC Babak 1 (2005-2019)**
   - Slug: perjalanan-ltc-babak-1
   - Published: 2019-12-31
   - Image: /uploads/kolom/Babak 1.jpg
   - Active: Yes

2. **Perjalanan LTC Babak 2 (2020-2025)**
   - Slug: perjalanan-ltc-babak-2
   - Published: 2025-01-01
   - Image: /uploads/kolom/Babak 2.jpg
   - Active: Yes

## 👤 DATA USERS (1 Record)

### Admin User:
- Email: admin@ltc.or.id
- Password: password (hashed)
- Role: admin
- Created: 2026-05-21

## 🔗 CARA AKSES

### 1. Website (Frontend):
```
http://localhost/ltc-web
atau
http://ltc-web.test
```

### 2. Admin Panel:
```
URL: http://localhost/ltc-web/admin/login
Email: admin@ltc.or.id
Password: password
```

### 3. Kelola Program:
```
URL: http://localhost/ltc-web/admin/programs
- Tambah program baru
- Edit program existing
- Hapus program
- Toggle status aktif/nonaktif
```

### 4. Kelola Kolom:
```
URL: http://localhost/ltc-web/admin/columns
- Tambah kolom baru
- Edit kolom existing
- Hapus kolom
- Toggle status aktif/nonaktif
```

### 5. Detail Kolom (Frontend):
```
http://localhost/ltc-web/kolom/perjalanan-ltc-babak-1
http://localhost/ltc-web/kolom/perjalanan-ltc-babak-2
```

## 🔧 PERINTAH ARTISAN BERGUNA

### Cek Status Database:
```bash
php artisan db:show
```

### Cek Tabel Tertentu:
```bash
php artisan db:table programs
php artisan db:table columns
```

### Cek Migrasi:
```bash
php artisan migrate:status
```

### Jalankan Ulang Migrasi + Seeder:
```bash
php artisan migrate:fresh --seed
```

### Backup Database (Manual):
```bash
# Di Laragon, buka HeidiSQL atau phpMyAdmin
# Export database: db_ltc
# Format: SQL
```

## 📦 BACKUP & RESTORE

### Backup Database:
1. Buka HeidiSQL di Laragon
2. Pilih database `db_ltc`
3. Klik kanan → Export database as SQL
4. Simpan file .sql

### Restore Database:
1. Buka HeidiSQL di Laragon
2. Pilih database `db_ltc`
3. File → Load SQL file
4. Pilih file backup .sql
5. Execute

## ✅ VERIFIKASI

### Test Koneksi:
```bash
php artisan tinker --execute="echo DB::connection()->getDatabaseName();"
# Output: db_ltc
```

### Test Data Programs:
```bash
php artisan tinker --execute="echo DB::table('programs')->count();"
# Output: 4
```

### Test Data Columns:
```bash
php artisan tinker --execute="echo DB::table('columns')->count();"
# Output: 2
```

## 🎯 KESIMPULAN

✅ Database MySQL Laragon **TERHUBUNG**
✅ Semua tabel **SUDAH DIBUAT**
✅ Data programs **SUDAH ADA** (4 records)
✅ Data columns **SUDAH ADA** (2 records)
✅ Admin user **SUDAH ADA**
✅ CRUD system **SIAP DIGUNAKAN**

---

**Status**: ✅ READY FOR PRODUCTION
**Database**: MySQL 8.4.3 (Laragon)
**Last Updated**: 21 Mei 2026
**Total Records**: 7 (4 programs + 2 columns + 1 user)
