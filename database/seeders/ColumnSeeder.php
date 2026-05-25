<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;
use Carbon\Carbon;

class ColumnSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $columns = [
            [
                'title' => 'Perjalanan LTC Babak 1 (2005-2019)',
                'slug' => 'perjalanan-ltc-babak-1',
                'excerpt' => 'Perjalanan panjang Lab Teater Ciputat dimulai pada tahun 2005, menandai awal dari sebuah gerakan seni teater yang mandiri dan progresif.',
                'content' => '<p>Perjalanan panjang Lab Teater Ciputat dimulai pada tahun 2005, menandai awal dari sebuah gerakan seni teater yang mandiri dan progresif. Selama 14 tahun pertama, LTC telah menjadi rumah bagi ratusan seniman dan menghasilkan berbagai karya teater yang berkarakter.</p>

<h2>Awal Mula (2005-2010)</h2>
<p>Lab Teater Ciputat didirikan dengan visi untuk menjadi inkubator seni teater yang mandiri. Pada periode awal ini, LTC fokus pada pembentukan identitas dan membangun fondasi yang kuat untuk perkembangan ke depan.</p>

<h2>Konsolidasi dan Pertumbuhan (2010-2015)</h2>
<p>Memasuki periode konsolidasi, LTC mulai mengembangkan program-program pelatihan yang lebih terstruktur. Berbagai workshop dan pertunjukan teater mulai rutin diselenggarakan, menarik perhatian komunitas seni di Jakarta dan sekitarnya.</p>

<h2>Ekspansi dan Kolaborasi (2015-2019)</h2>
<p>Periode ini menandai ekspansi LTC ke berbagai kolaborasi dengan komunitas seni lainnya. LTC tidak hanya fokus pada teater, tetapi juga mulai mengeksplorasi interdisipliner dengan seni rupa, musik, dan tari.</p>

<h2>Pencapaian Babak 1</h2>
<ul>
<li>Lebih dari 500 seniman telah terlibat dalam berbagai program LTC</li>
<li>Puluhan pertunjukan teater telah diproduksi dan dipentaskan</li>
<li>Ratusan workshop dan pelatihan telah diselenggarakan</li>
<li>Kolaborasi dengan berbagai komunitas seni di Indonesia</li>
</ul>

<p>Babak pertama perjalanan LTC menjadi fondasi yang kuat untuk transformasi di babak berikutnya, membawa semangat kemandirian kreatif dan kolaborasi yang setara.</p>',
                'image' => '/uploads/kolom/Babak 1.jpg',
                'published_date' => Carbon::parse('2019-12-31'),
                'is_active' => true,
            ],
            [
                'title' => 'Perjalanan LTC Babak 2 (2020-2025)',
                'slug' => 'perjalanan-ltc-babak-2',
                'excerpt' => 'Memasuki babak kedua, LTC Indonesia terus berkembang dengan semangat kolaborasi yang lebih luas.',
                'content' => '<p>Memasuki babak kedua, LTC Indonesia terus berkembang dengan semangat kolaborasi yang lebih luas. Periode 2020-2025 menandai transformasi menuju ekosistem seni yang lebih inklusif, dengan fokus pada riset interdisipliner dan keterlibatan komunitas yang lebih mendalam.</p>

<h2>Transformasi Digital (2020-2021)</h2>
<p>Pandemi COVID-19 mendorong LTC untuk bertransformasi secara digital. Berbagai program pelatihan dan pertunjukan mulai dilakukan secara online, membuka akses yang lebih luas bagi seniman dari berbagai daerah di Indonesia.</p>

<h2>Riset Interdisipliner (2021-2023)</h2>
<p>LTC mulai mengembangkan program riset interdisipliner yang menggabungkan teater dengan berbagai disiplin ilmu lainnya. Kolaborasi dengan akademisi, peneliti, dan praktisi dari berbagai bidang memperkaya perspektif dalam berkarya.</p>

<h2>Keterlibatan Komunitas (2023-2025)</h2>
<p>Periode ini menandai penguatan keterlibatan komunitas lokal dalam proses kreatif LTC. Program-program berbasis komunitas dikembangkan untuk memperkuat ikatan sosial melalui seni teater.</p>

<h2>Program Unggulan Babak 2</h2>
<ul>
<li><strong>Riset Interdisipliner:</strong> Menggabungkan berbagai disiplin ilmu untuk mengeksplorasi seni teater kontemporer</li>
<li><strong>Kolaborasi Lintas Budaya:</strong> Memfasilitasi kolaborasi antara seniman dari berbagai latar belakang budaya</li>
<li><strong>Keterlibatan Komunitas:</strong> Melibatkan komunitas lokal dalam proses kreatif dan pertunjukan</li>
<li><strong>Penciptaan Karya Individu/Kolektif:</strong> Mendukung seniman dalam menciptakan karya dengan pendampingan profesional</li>
</ul>

<h2>Visi ke Depan</h2>
<p>LTC Indonesia berkomitmen untuk terus menjadi inkubator seni teater yang mandiri dan progresif, membangun ekosistem kolaborasi yang setara dan bermartabat. Dengan semangat kemandirian kreatif, kolektif kolegial, dan laboratorium eksperimen, LTC siap menghadapi tantangan dan peluang di masa depan.</p>',
                'image' => '/uploads/kolom/Babak 2.jpg',
                'published_date' => Carbon::parse('2025-01-01'),
                'is_active' => true,
            ],
        ];

        foreach ($columns as $column) {
            Column::create($column);
        }
    }
}
