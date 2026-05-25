<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;

class UpdateBabak2ContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $column = Column::where('slug', 'perjalanan-ltc-babak-2')->first();
        
        if ($column) {
            $column->content = '<p>Memasuki tahun perjalanan ke-15, LTC melakukan penguatan rumusan visi misi dan penyegaran dalam struktur kepengurusan. Hal ini untuk mengoptimalkan bentuk organisasi teater yang diniatkan terbuka dan mandiri serta demi menimbang kembali potensi setiap individu seniman untuk berkembang dalam pergaulan nasional dan internasional. Dengan cara mendorong terjadinya proses kreatif yang setara sekaligus penguatan skill dan pengetahuan setiap seniman. Upaya ini lebih dari sekedar membuka kemungkinan bentuk-bentuk artistik pertunjukan. Oleh karenanya, semangat eksperimental dalam kerja laboratorium diperkuat dalam bentuk kajian dan workshop, dan perluasan kerja sama dengan berbagai komunitas.</p>

<h2>Kolaborasi Internasional</h2>

<p>Untuk itu, setelah melakukan kolaborasi pertunjukan dengan dua sutradara <strong>Junnoisuke Tada (Jepang)</strong> dan <strong>Jo Khukatas (Malaysia)</strong> beserta para aktor mereka pada Maret 2020 di Jakarta. LTC telah melaksanakan sejumlah program lanjutan untuk 3 tahun ke depan, antara lain:</p>

<ul>
<li>Kolaborasi LTC dan <strong>Shelf Company of Japan</strong> bertema <em>Crossing Text Mishima-Danarto: Between Mystery and Mystical</em></li>
<li>Kolaborasi LTC dan pertunjukan karya berjudul <strong>Mata Air Mata</strong> dalam pementasan undangan dari <strong>Festival Toga Internasional 2023</strong> di Jepang</li>
</ul>

<h2>Intermediasi Kultural Berkelanjutan</h2>

<p>Setelah terlaksana dua karya itu, LTC tetap berkonsentrasi pada kerja sama dengan masyarakat di <strong>Kepulauan Seribu</strong> untuk melanjutkan proses intermediasi yang telah dilakukan sebelumnya, dan kerjasama yang baru dirintis dengan <strong>Pondok Pesantren Nurul Huda Cileungsi-Bogor</strong> dalam rangka penguatan potensi, karakter, dan jati diri santri.</p>

<h2>Program Dapur LTC</h2>

<p>Pada perjalanan LTC berikutnya dan salah satu upaya untuk meningkatkan kapasitas pelaku seni Indonesia dan memperluas jejaring kesenian, <strong>Manajemen Talenta Nasional Kemendikbudristek</strong> mengajak LTC untuk merumuskan platform pembibitan talenta teater Indonesia dengan program <strong>Dapur LTC</strong> yang menitikberatkan pada daya inisiatif dan daya partisipatif. Di samping kerja-kerja yang bermitra, LTC juga sedang fokus pada program internal yang bertolak pada visi misi LTC.</p>

<h2>Visi ke Depan</h2>

<p>Babak kedua perjalanan LTC menandai transformasi menuju ekosistem seni yang lebih inklusif dan kolaboratif. Dengan fokus pada riset interdisipliner, kolaborasi lintas budaya, dan keterlibatan komunitas yang lebih mendalam, LTC terus berkomitmen untuk menjadi inkubator seni teater yang mandiri dan progresif, membangun ekosistem kolaborasi yang setara dan bermartabat.</p>';
            
            $column->excerpt = 'Penguatan Visi Misi dan Kolaborasi Internasional';
            
            $column->save();
            
            echo "Konten dan excerpt kolom Perjalanan LTC Babak 2 berhasil diupdate!\n";
        } else {
            echo "Kolom tidak ditemukan!\n";
        }
    }
}
