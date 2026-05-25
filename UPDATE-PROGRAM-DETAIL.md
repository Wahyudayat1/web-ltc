# Update: Halaman Detail Program

## ✅ FITUR BARU BERHASIL DITAMBAHKAN

### Yang Ditambahkan:
1. ✅ Field `detail_content` dan `detail_content_en` di tabel programs
2. ✅ Route `/program/{id}` untuk detail program
3. ✅ Method `programDetail()` di HomeController
4. ✅ View `program-detail.blade.php` untuk tampilan detail
5. ✅ Link "Baca Selengkapnya" di homepage mengarah ke detail
6. ✅ Data konten detail untuk program "Riset Interdisipliner"

---

## 📋 DATABASE CHANGES

### Migration Baru:
```php
// File: database/migrations/2026_05_22_113417_add_detail_content_to_programs_table.php

Schema::table('programs', function (Blueprint $table) {
    $table->text('detail_content')->nullable()->after('description_en');
    $table->text('detail_content_en')->nullable()->after('detail_content');
});
```

### Struktur Tabel Programs (Updated):
```
programs
├── id
├── title
├── title_en
├── description
├── description_en
├── detail_content        ← BARU
├── detail_content_en     ← BARU
├── image
├── order
├── is_active
├── created_at
└── updated_at
```

---

## 📝 KONTEN PROGRAM "RISET INTERDISIPLINER"

### Detail Content (Indonesia):
```
Lab Teater Ciputat memandang penciptaan karya teater bukan semata sebagai aktivitas artistik yang bertumpu pada intuisi estetis, tetapi sebagai proses produksi pengetahuan yang melibatkan riset interdisipliner secara serius dan berkelanjutan. Dalam konteks masyarakat kontemporer yang ditandai oleh kompleksitas persoalan sosial, perubahan teknologi, krisis ekologis, transformasi budaya populer, hingga fragmentasi identitas, teater tidak lagi cukup dipahami hanya sebagai praktik representasi panggung. Ia perlu hadir sebagai ruang dialog kritis yang mampu membaca, menerjemahkan, dan merespons realitas melalui pendekatan yang melampaui batas-batas disiplin seni pertunjukan konvensional. 

Berangkat dari kesadaran tersebut, Lab Teater Ciputat mengembangkan metode penciptaan yang mempertemukan teater dengan berbagai bidang pengetahuan seperti antropologi, sosiologi, sejarah, filsafat, kajian media, studi urban, politik, psikologi, hingga kajian digital dan budaya visual.

Pendekatan interdisipliner ini diwujudkan sejak tahap awal penciptaan karya melalui praktik riset lapangan, observasi sosial, pembacaan arsip, wawancara, studi literatur, hingga eksplorasi fenomena keseharian masyarakat. Aktor dan kreator tidak hanya dilatih untuk menguasai teknik tubuh dan vokal, tetapi juga didorong menjadi pembaca realitas yang aktif, sensitif, dan reflektif. Dalam proses tersebut, tubuh aktor dipahami sebagai ruang pertemuan antara pengalaman personal, ingatan kolektif, dan dinamika sosial-politik yang lebih luas. Oleh karena itu, penciptaan karya di Lab Teater Ciputat selalu berangkat dari upaya memahami konteks secara mendalam sebelum diterjemahkan ke dalam bentuk artistik.

Dalam praktiknya, riset interdisipliner memungkinkan karya-karya Lab Teater Ciputat memiliki kedalaman wacana sekaligus relevansi sosial yang kuat. Mitos lokal dapat dibaca melalui perspektif antropologi budaya; isu urban dan keterasingan dipahami melalui pendekatan sosiologi kota; persoalan identitas dan memori kolektif dibedah melalui teori poskolonial dan kajian sejarah; sementara perkembangan teknologi digital dibaca sebagai bagian dari perubahan cara manusia membangun relasi sosial dan pengalaman estetik. Dengan demikian, pertunjukan teater tidak berhenti pada fungsi hiburan atau ekspresi emosional semata, tetapi berkembang menjadi medium produksi pengetahuan publik yang membuka ruang refleksi kritis bagi penonton.

Lebih jauh, pendekatan ini juga membangun kultur kerja kolektif yang mempertemukan seniman, peneliti, akademisi, komunitas lokal, dan publik dalam satu ekosistem dialogis. Lab Teater Ciputat percaya bahwa penciptaan artistik yang hidup lahir dari perjumpaan berbagai perspektif, pengalaman, dan disiplin ilmu yang saling memperkaya. Oleh sebab itu, proses kreatif dipahami sebagai laboratorium sosial yang memungkinkan pertukaran gagasan berlangsung secara terbuka, setara, dan kolaboratif. Dalam kerangka ini, seni teater bukan sekadar ruang representasi, melainkan juga ruang produksi makna, pembacaan zaman, dan pencarian kemungkinan-kemungkinan sosial baru di tengah masyarakat yang terus berubah.
```

---

## 🔗 ROUTING

### Route Baru:
```php
// File: routes/web.php
Route::get('/program/{id}', [HomeController::class, 'programDetail'])->name('program.detail');
```

### URL Pattern:
```
http://localhost/ltc-web/program/1  → Riset Interdisipliner
http://localhost/ltc-web/program/2  → Kolaborasi Lintas Budaya
http://localhost/ltc-web/program/3  → Keterlibatan Komunitas
http://localhost/ltc-web/program/4  → Penciptaan Karya Individu/Kolektif
```

---

## 🎨 TAMPILAN HALAMAN DETAIL

### Struktur Halaman:
```
┌─────────────────────────────────────┐
│  NAVIGATION BAR                     │
├─────────────────────────────────────┤
│  HERO SECTION                       │
│  • Breadcrumb (Home / Program / ..) │
│  • Judul Program (Besar)            │
│  • Featured Image                   │
├─────────────────────────────────────┤
│  CONTENT SECTION                    │
│  • Description (Ringkasan)          │
│  • Detail Content (Teks Panjang)    │
│  • Back Button                      │
├─────────────────────────────────────┤
│  RELATED PROGRAMS                   │
│  • 3 Program Lainnya (Grid)         │
├─────────────────────────────────────┤
│  FOOTER                             │
└─────────────────────────────────────┘
```

### Fitur Tampilan:
- ✅ Responsive design (mobile, tablet, desktop)
- ✅ Breadcrumb navigation
- ✅ Featured image dengan aspect ratio 16:9
- ✅ Typography yang readable (text-justify, line-height 1.8)
- ✅ Related programs dengan hover effect
- ✅ Back button ke section programs
- ✅ Bilingual support (ID/EN)

---

## 🌐 CARA MENGAKSES

### Dari Homepage:
1. Buka `http://localhost/ltc-web`
2. Scroll ke section "Program"
3. Klik tombol **"Pelajari Lebih Lanjut"** pada program manapun
4. Akan masuk ke halaman detail program

### Direct URL:
```
http://localhost/ltc-web/program/1
```

### Dari Admin Panel:
1. Login ke admin: `http://localhost/ltc-web/admin/login`
2. Kelola Programs: `http://localhost/ltc-web/admin/programs`
3. Edit program untuk menambah/mengubah detail content

---

## 🔧 CARA MENAMBAH KONTEN DETAIL PROGRAM LAIN

### Via Admin Panel (Recommended):
1. Login ke admin panel
2. Klik menu "Program"
3. Klik "Edit" pada program yang ingin ditambahkan konten
4. **CATATAN**: Form edit belum ada field detail_content, perlu ditambahkan

### Via Database (Sementara):
```sql
UPDATE programs 
SET detail_content = 'Teks detail program...' 
WHERE id = 2;
```

### Via Tinker:
```bash
php artisan tinker

DB::table('programs')->where('id', 2)->update([
    'detail_content' => 'Teks detail program kolaborasi...'
]);
```

---

## 📋 TODO: UPDATE FORM ADMIN

### Yang Perlu Ditambahkan:
File: `resources/views/admin/programs/create.blade.php`
File: `resources/views/admin/programs/edit.blade.php`

Tambahkan field:
```html
<!-- Detail Content Indonesia -->
<div class="mt-6">
    <label for="detail_content" class="block text-sm font-medium text-gray-700 mb-2">
        Detail Content (Indonesia)
    </label>
    <textarea name="detail_content" id="detail_content" rows="12"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">{{ old('detail_content', $program->detail_content ?? '') }}</textarea>
    <p class="mt-1 text-xs text-gray-500">Konten lengkap yang ditampilkan di halaman detail</p>
</div>

<!-- Detail Content English -->
<div class="mt-6">
    <label for="detail_content_en" class="block text-sm font-medium text-gray-700 mb-2">
        Detail Content (English)
    </label>
    <textarea name="detail_content_en" id="detail_content_en" rows="12"
        class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-yellow-500 focus:border-transparent">{{ old('detail_content_en', $program->detail_content_en ?? '') }}</textarea>
    <p class="mt-1 text-xs text-gray-500">Full content displayed on detail page (English version)</p>
</div>
```

---

## ✅ STATUS PROGRAM

### Program dengan Detail Content:
1. ✅ **Riset Interdisipliner** (ID: 1) - LENGKAP
2. ❌ **Kolaborasi Lintas Budaya** (ID: 2) - Belum ada
3. ❌ **Keterlibatan Komunitas** (ID: 3) - Belum ada
4. ❌ **Penciptaan Karya Individu/Kolektif** (ID: 4) - Belum ada

### Cara Menambahkan:
Kirimkan teks detail untuk program 2, 3, dan 4, maka saya akan update ke database.

---

## 🎯 KESIMPULAN

✅ Halaman detail program berhasil dibuat
✅ Route `/program/{id}` sudah berfungsi
✅ Link "Baca Selengkapnya" sudah mengarah ke detail
✅ Program "Riset Interdisipliner" sudah memiliki konten lengkap
✅ Tampilan responsive dan clean
✅ Bilingual support (ID/EN)
⚠️ Form admin perlu update untuk menambah field detail_content
⚠️ Program 2, 3, 4 belum memiliki detail content

---

**Status**: ✅ COMPLETED (dengan catatan)
**Date**: 22 Mei 2026
**Files Created/Modified**: 
- Migration: `2026_05_22_113417_add_detail_content_to_programs_table.php`
- Model: `app/Models/Program.php`
- Controller: `app/Http/Controllers/HomeController.php`
- Route: `routes/web.php`
- View: `resources/views/program-detail.blade.php`
- View: `resources/views/welcome.blade.php`
