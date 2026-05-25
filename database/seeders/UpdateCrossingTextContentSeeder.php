<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;

class UpdateCrossingTextContentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $column = Column::where('slug', 'crossing-text-2-warisan-bunga-hitam')->first();
        
        if ($column) {
            $column->content = '<p>Proyek yang sedang berlangsung ini merupakan karya baru yang dapat disebut sebagai <strong>CROSSING TEXT 2.0</strong>, berdasarkan bahasa bersama yang telah dibangun dan dipupuk selama proses produksi bersama dalam jangka panjang, dalam konteks tubuh dan bahasa, serta cara kami saling mengamati budaya masing-masing. Karya ini mengangkat konteks sosial dan politik yang spesifik terhadap masyarakat Indonesia, namun juga menyampaikan pesan yang kuat dan relevan secara global. Kami telah memutuskan untuk memproduksinya sebagai kerja kolaboratif antara dua kelompok teater, dengan tujuan untuk membagikannya tidak hanya di Tokyo, tetapi juga di panggung internasional.</p>

<p>Proyek ini bertujuan untuk menanggapi berbagai tantangan yang dihadapi Asia kontemporer, sekaligus mencerminkan kepekaan estetik baik dari Indonesia maupun Jepang. Produksi ini sangat cocok untuk disajikan dalam konteks Indonesia dan Asia.</p>

<h2>TENTANG KARYA</h2>
<p><em>(Kekuasaan melahirkan jejak. Tubuh menyimpan warisan)</em></p>

<p>Proyek ini merupakan pengembangan dari karya "Sebelum Bunga Hitam" yang terinspirasi dari karakter Macbeth karya William Shakespeare, menjadi karya kolaboratif lintas negara antara Indonesia dan Jepang. Tema utama berkisar pada warisan kekuasaan dan trauma yang diwariskan dari generasi ke generasi—baik secara personal, politik, maupun spiritual.</p>

<p>Dalam dunia yang dilanda konflik kekuasaan, krisis identitas, dan trauma kolektif, tubuh menjadi arsip yang menyimpan dan mereproduksi sejarah. Kolaborasi ini menjadi upaya menjahit ulang fragmen sejarah tersebut melalui pertemuan dua budaya: Indonesia dan Jepang, melalui pendekatan artistik yang inovatif.</p>

<h2>CATATAN SENIMAN TENTANG KARYA</h2>

<p><strong>Sebelum Bunga Hitam</strong> adalah sebuah karya teater yang berakar dari narasi klasik Macbeth karya William Shakespeare. Karya ini awalnya dikonsepsikan dan dipentaskan sebagai pertunjukan monolog di Japan Foundation Jakarta pada tahun 2022, kemudian dipentaskan ulang pada tahun 2023 di Teater Utan Kayu dengan penyutradaraan visual dan artistik yang lebih matang, serta keterlibatan yang lebih dalam terhadap isu-isu sosial-politik kontemporer.</p>

<p>Karya yang terus berkembang ini mencerminkan komitmen saya untuk menafsirkan ulang teks-teks klasik melalui lensa personal dan kolektif. Dalam versi terbarunya, Sebelum Bunga Hitam dibentuk melalui kolaborasi dengan sutradara dan aktor dari Japanese Theatre Company shelf, dan dimainkan oleh 6 aktor.</p>

<p>Narasi dimulai dalam sebuah ruang psikologis—sebuah kamar yang dipenuhi hasrat, ingatan, dan ambisi—ditandai dengan permainan piano yang gelisah serta pergeseran antara karakter dan komentator.</p>

<p>Sebuah kasur dan bantal putih melambangkan kemurnian dan kepolosan, yang kemudian terganggu oleh noda darah yang semakin membesar: sebuah metafora visual atas rasa bersalah yang tak terhapuskan dan dampak korosif dari ambisi yang tak terkendali. Gambar ini menjadi motif sentral dari pertunjukan, menggema sebagai peluruhan batin manusia di hadapan kekuasaan dan keinginan.</p>

<h3>Macbeth sebagai Kondisi</h3>

<p>Bagi saya, Macbeth bukan sekadar tokoh, tetapi sebuah kondisi—keadaan psikologis yang bersemayam dalam diri kita semua. Ia tidak lagi hidup hanya sebagai sosok historis atau fiksi, melainkan sebagai kata sifat: kehadiran keraguan, ambisi, kemarahan, dan godaan. Para aktor keluar-masuk dari kondisi ini, menempati ruang antara representasi dan perenungan.</p>

<p>Dengan meninjau ulang teks-teks klasik, saya ingin mengeksplorasi kesinambungan pergulatan manusia—bagaimana kekuasaan, ketakutan, dan ambisi tetap relevan secara intim di masa kini. <strong>Sebelum Bunga Hitam</strong> adalah sebuah undangan untuk menghadapi warisan-warisan ini, bukan sebagai gema yang jauh, melainkan sebagai kekuatan hidup yang membentuk kehidupan kita sehari-hari.</p>

<p class="text-right mt-8"><em>Best,<br>Sir Ilham Jambak (Director)</em></p>';
            
            $column->save();
            
            echo "Konten kolom CROSSING TEXT 2.0 berhasil diupdate!\n";
        } else {
            echo "Kolom tidak ditemukan!\n";
        }
    }
}
