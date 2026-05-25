<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Program;

class ProgramSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $programs = [
            [
                'title' => 'Riset Interdisipliner',
                'title_en' => 'Interdisciplinary Research',
                'description' => 'Program riset yang menggabungkan berbagai disiplin ilmu untuk mengeksplorasi dan mengembangkan seni teater kontemporer.',
                'description_en' => 'Research program that combines various disciplines to explore and develop contemporary theater arts.',
                'image' => '/uploads/program/riset interdisipliner.JPG',
                'order' => 1,
                'is_active' => true,
            ],
            [
                'title' => 'Kolaborasi Lintas Budaya',
                'title_en' => 'Cross-Cultural Collaboration',
                'description' => 'Memfasilitasi kolaborasi antara seniman dari berbagai latar belakang budaya untuk menciptakan karya yang kaya dan beragam.',
                'description_en' => 'Facilitating collaboration between artists from various cultural backgrounds to create rich and diverse works.',
                'image' => '/uploads/program/Lintas Budaya.JPG',
                'order' => 2,
                'is_active' => true,
            ],
            [
                'title' => 'Keterlibatan Komunitas',
                'title_en' => 'Community Engagement',
                'description' => 'Melibatkan komunitas lokal dalam proses kreatif dan pertunjukan untuk memperkuat ikatan sosial melalui seni.',
                'description_en' => 'Involving local communities in the creative process and performances to strengthen social bonds through art.',
                'image' => '/uploads/program/Keterbatasan komunitas .jpg',
                'order' => 3,
                'is_active' => true,
            ],
            [
                'title' => 'Penciptaan Karya Individu/Kolektif',
                'title_en' => 'Individual/Collective Work Creation',
                'description' => 'Mendukung seniman dalam menciptakan karya baik secara individu maupun kolektif dengan pendampingan profesional.',
                'description_en' => 'Supporting artists in creating works both individually and collectively with professional mentorship.',
                'image' => '/uploads/program/Penciptaan Karya Individu.JPG',
                'order' => 4,
                'is_active' => true,
            ],
        ];

        foreach ($programs as $program) {
            Program::create($program);
        }
    }
}
