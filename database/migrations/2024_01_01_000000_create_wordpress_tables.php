<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Buat tabel wp_posts
        Schema::create('wp_posts', function (Blueprint $table) {
            $table->bigIncrements('ID');
            $table->bigInteger('post_author')->default(0);
            $table->dateTime('post_date')->nullable();
            $table->dateTime('post_date_gmt')->nullable();
            $table->longText('post_content');
            $table->text('post_title');
            $table->text('post_excerpt')->nullable();
            $table->string('post_status', 20)->default('publish');
            $table->string('comment_status', 20)->default('open');
            $table->string('ping_status', 20)->default('open');
            $table->string('post_password', 255)->default('');
            $table->string('post_name', 200)->default('');
            $table->text('to_ping')->nullable();
            $table->text('pinged')->nullable();
            $table->dateTime('post_modified')->nullable();
            $table->dateTime('post_modified_gmt')->nullable();
            $table->longText('post_content_filtered')->nullable();
            $table->bigInteger('post_parent')->default(0);
            $table->string('guid', 255)->default('');
            $table->integer('menu_order')->default(0);
            $table->string('post_type', 20)->default('post');
            $table->string('post_mime_type', 100)->default('');
            $table->bigInteger('comment_count')->default(0);
            
            $table->index('post_name');
            $table->index('post_type');
            $table->index('post_status');
            $table->index('post_date');
        });

        // Buat tabel wp_postmeta
        Schema::create('wp_postmeta', function (Blueprint $table) {
            $table->bigIncrements('meta_id');
            $table->bigInteger('post_id')->default(0);
            $table->string('meta_key', 255)->nullable();
            $table->longText('meta_value')->nullable();
            
            $table->index('post_id');
            $table->index('meta_key');
        });

        // Insert data dummy untuk testing
        DB::table('wp_posts')->insert([
            [
                'post_author' => 1,
                'post_date' => now(),
                'post_date_gmt' => now(),
                'post_content' => '<p>Yayasan LTC mengadakan program pelatihan komputer gratis untuk masyarakat. Program ini bertujuan untuk meningkatkan literasi digital di kalangan masyarakat.</p><img src="/uploads/2024/04/pelatihan-komputer.jpg" alt="Pelatihan Komputer">',
                'post_title' => 'Program Pelatihan Komputer Gratis untuk Masyarakat',
                'post_excerpt' => 'Yayasan LTC mengadakan program pelatihan komputer gratis untuk meningkatkan literasi digital masyarakat.',
                'post_status' => 'publish',
                'post_name' => 'program-pelatihan-komputer-gratis',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/04/pelatihan-komputer.jpg',
                'post_modified' => now(),
                'post_modified_gmt' => now(),
            ],
            [
                'post_author' => 1,
                'post_date' => now()->subDays(1),
                'post_date_gmt' => now()->subDays(1),
                'post_content' => '<p>Yayasan LTC memberikan beasiswa pendidikan kepada 50 siswa berprestasi dari keluarga kurang mampu. Beasiswa ini mencakup biaya sekolah dan perlengkapan belajar.</p>',
                'post_title' => 'Beasiswa Pendidikan untuk 50 Siswa Berprestasi',
                'post_excerpt' => 'Yayasan LTC memberikan beasiswa pendidikan kepada 50 siswa berprestasi dari keluarga kurang mampu.',
                'post_status' => 'publish',
                'post_name' => 'beasiswa-pendidikan-siswa-berprestasi',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/04/beasiswa.jpg',
                'post_modified' => now()->subDays(1),
                'post_modified_gmt' => now()->subDays(1),
            ],
            [
                'post_author' => 1,
                'post_date' => now()->subDays(2),
                'post_date_gmt' => now()->subDays(2),
                'post_content' => '<p>Kegiatan bakti sosial Yayasan LTC di Desa Sukamaju berhasil membantu 100 keluarga dengan paket sembako dan layanan kesehatan gratis.</p>',
                'post_title' => 'Bakti Sosial di Desa Sukamaju',
                'post_excerpt' => 'Kegiatan bakti sosial Yayasan LTC membantu 100 keluarga dengan paket sembako dan layanan kesehatan gratis.',
                'post_status' => 'publish',
                'post_name' => 'bakti-sosial-desa-sukamaju',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/05/baksos.jpg',
                'post_modified' => now()->subDays(2),
                'post_modified_gmt' => now()->subDays(2),
            ],
            [
                'post_author' => 1,
                'post_date' => now()->subDays(3),
                'post_date_gmt' => now()->subDays(3),
                'post_content' => '<p>Workshop kewirausahaan untuk pemuda desa diselenggarakan oleh Yayasan LTC. Peserta diajarkan cara memulai usaha kecil dan mengelola keuangan.</p>',
                'post_title' => 'Workshop Kewirausahaan untuk Pemuda Desa',
                'post_excerpt' => 'Workshop kewirausahaan mengajarkan pemuda desa cara memulai usaha kecil dan mengelola keuangan.',
                'post_status' => 'publish',
                'post_name' => 'workshop-kewirausahaan-pemuda',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/05/workshop.jpg',
                'post_modified' => now()->subDays(3),
                'post_modified_gmt' => now()->subDays(3),
            ],
            [
                'post_author' => 1,
                'post_date' => now()->subDays(4),
                'post_date_gmt' => now()->subDays(4),
                'post_content' => '<p>Perpustakaan digital Yayasan LTC kini dapat diakses secara online. Tersedia ribuan buku digital gratis untuk masyarakat umum.</p>',
                'post_title' => 'Perpustakaan Digital LTC Kini Online',
                'post_excerpt' => 'Perpustakaan digital Yayasan LTC menyediakan ribuan buku digital gratis yang dapat diakses online.',
                'post_status' => 'publish',
                'post_name' => 'perpustakaan-digital-ltc-online',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/06/perpustakaan.jpg',
                'post_modified' => now()->subDays(4),
                'post_modified_gmt' => now()->subDays(4),
            ],
            [
                'post_author' => 1,
                'post_date' => now()->subDays(5),
                'post_date_gmt' => now()->subDays(5),
                'post_content' => '<p>Program pemberdayaan perempuan melalui pelatihan menjahit dan kerajinan tangan. Peserta mendapat pelatihan gratis dan bantuan modal usaha.</p>',
                'post_title' => 'Program Pemberdayaan Perempuan Melalui Kerajinan',
                'post_excerpt' => 'Program pemberdayaan perempuan dengan pelatihan menjahit dan kerajinan tangan plus bantuan modal usaha.',
                'post_status' => 'publish',
                'post_name' => 'pemberdayaan-perempuan-kerajinan',
                'post_type' => 'post',
                'guid' => 'http://localhost/wp-content/uploads/2024/06/kerajinan.jpg',
                'post_modified' => now()->subDays(5),
                'post_modified_gmt' => now()->subDays(5),
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wp_postmeta');
        Schema::dropIfExists('wp_posts');
    }
};
