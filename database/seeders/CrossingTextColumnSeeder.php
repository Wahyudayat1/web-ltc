<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;
use Carbon\Carbon;

class CrossingTextColumnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Column::create([
            'title' => 'CROSSING TEXT 2.0 : WARISAN BUNGA HITAM',
            'slug' => 'crossing-text-2-warisan-bunga-hitam',
            'excerpt' => 'Crossing Text 2.0 adalah program riset dan penciptaan teater yang mengeksplorasi warisan budaya melalui pendekatan intertekstual dan interdisipliner.',
            'content' => '<p>Crossing Text 2.0: Warisan Bunga Hitam adalah program riset dan penciptaan teater yang mengeksplorasi warisan budaya Indonesia melalui pendekatan intertekstual dan interdisipliner. Program ini merupakan kelanjutan dari seri Crossing Text yang telah menjadi salah satu program unggulan Lab Teater Ciputat dalam mengembangkan metodologi penciptaan teater kontemporer.</p>

<h2>Konsep Warisan Bunga Hitam</h2>
<p>Warisan Bunga Hitam merujuk pada narasi-narasi yang terlupakan, terpinggirkan, atau sengaja dihilangkan dalam sejarah resmi. Bunga hitam menjadi metafora untuk cerita-cerita yang tumbuh di bayang-bayang, namun memiliki akar yang kuat dalam memori kolektif masyarakat. Program ini berupaya menggali, merekonstruksi, dan menafsir ulang warisan-warisan tersebut melalui medium teater.</p>

<h2>Metodologi Crossing Text</h2>
<p>Crossing Text adalah pendekatan penciptaan yang mempertemukan berbagai teks dari berbagai sumber, periode, dan konteks untuk menghasilkan makna baru. Dalam Crossing Text 2.0, metodologi ini diperdalam dengan:</p>

<ul>
<li><strong>Riset Arsip:</strong> Penelusuran dokumen sejarah, naskah lama, dan arsip budaya yang jarang diakses</li>
<li><strong>Wawancara Oral History:</strong> Pengumpulan cerita dari pelaku sejarah dan saksi mata</li>
<li><strong>Analisis Intertekstual:</strong> Membaca hubungan antara berbagai teks dan konteks</li>
<li><strong>Eksperimen Panggung:</strong> Menerjemahkan temuan riset ke dalam bahasa teater kontemporer</li>
</ul>

<h2>Proses Penciptaan</h2>
<p>Program ini melibatkan aktor, peneliti, penulis, dan seniman dari berbagai disiplin dalam proses kolaboratif selama beberapa bulan. Proses dimulai dengan fase riset intensif, dilanjutkan dengan workshop eksplorasi, hingga akhirnya menghasilkan pertunjukan teater yang utuh.</p>

<h3>Fase 1: Riset dan Pengumpulan Material</h3>
<p>Tim melakukan riset mendalam terhadap tema Warisan Bunga Hitam, mengumpulkan berbagai sumber primer dan sekunder, serta melakukan observasi lapangan ke lokasi-lokasi yang relevan dengan narasi yang akan diangkat.</p>

<h3>Fase 2: Workshop dan Eksplorasi</h3>
<p>Material riset kemudian dieksplorasi melalui berbagai workshop yang melibatkan tubuh, suara, dan ruang. Aktor diajak untuk merespons material secara personal dan kolektif, mencari kemungkinan-kemungkinan artistik dari temuan riset.</p>

<h3>Fase 3: Penyusunan dan Rehearsal</h3>
<p>Dari hasil eksplorasi, tim menyusun struktur pertunjukan dan melakukan rehearsal intensif. Proses ini bersifat organik dan terbuka terhadap perubahan, memungkinkan karya berkembang sesuai dengan dinamika proses kreatif.</p>

<h3>Fase 4: Pertunjukan dan Diskusi Publik</h3>
<p>Pertunjukan dipentaskan untuk publik, disertai dengan sesi diskusi yang melibatkan penonton, seniman, dan akademisi. Diskusi ini menjadi ruang refleksi bersama tentang tema yang diangkat dan relevansinya dengan konteks kontemporer.</p>

<h2>Tema dan Narasi</h2>
<p>Warisan Bunga Hitam mengangkat berbagai tema yang berkaitan dengan sejarah yang terpinggirkan, seperti:</p>

<ul>
<li>Narasi perempuan dalam sejarah perjuangan</li>
<li>Cerita komunitas adat yang tergusur</li>
<li>Memori korban kekerasan politik</li>
<li>Tradisi lokal yang terancam punah</li>
<li>Kisah-kisah marginal dalam arsip kolonial</li>
</ul>

<h2>Kolaborasi dan Keterlibatan Komunitas</h2>
<p>Program ini tidak hanya melibatkan seniman profesional, tetapi juga membuka ruang bagi partisipasi komunitas. Melalui workshop terbuka dan program residensi, masyarakat diajak untuk turut serta dalam proses penciptaan, berbagi cerita, dan menjadi bagian dari narasi yang dibangun.</p>

<h2>Output dan Dampak</h2>
<p>Selain pertunjukan teater, program ini juga menghasilkan berbagai output seperti:</p>

<ul>
<li>Publikasi riset dan dokumentasi proses</li>
<li>Arsip digital berupa video, foto, dan rekaman audio</li>
<li>Workshop dan pelatihan untuk seniman muda</li>
<li>Diskusi publik dan seminar</li>
<li>Kolaborasi dengan institusi pendidikan dan budaya</li>
</ul>

<h2>Visi ke Depan</h2>
<p>Crossing Text 2.0: Warisan Bunga Hitam adalah bagian dari komitmen Lab Teater Ciputat untuk terus mengembangkan teater sebagai medium pembacaan kritis terhadap sejarah dan realitas sosial. Program ini diharapkan dapat membuka ruang dialog tentang warisan budaya yang beragam dan kompleks, serta mendorong kesadaran kolektif tentang pentingnya menjaga dan merawat memori bersama.</p>

<p>Melalui pendekatan yang rigoris namun tetap terbuka, program ini berupaya menjembatani masa lalu dan masa kini, tradisi dan kontemporer, serta individu dan kolektif dalam sebuah pengalaman teater yang bermakna dan transformatif.</p>',
            'image' => '/uploads/2024/04/3.jpeg',
            'published_date' => Carbon::now(),
            'is_active' => true,
        ]);
    }
}
