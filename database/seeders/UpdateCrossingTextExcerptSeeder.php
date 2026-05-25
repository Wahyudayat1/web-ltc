<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;

class UpdateCrossingTextExcerptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $column = Column::where('slug', 'crossing-text-2-warisan-bunga-hitam')->first();
        
        if ($column) {
            $column->excerpt = 'Sebuah proyek kolaborasi teater antara Lab Teater Ciputat dan Theatre Company shelf';
            $column->save();
            
            echo "Excerpt kolom CROSSING TEXT 2.0 berhasil diupdate!\n";
        } else {
            echo "Kolom tidak ditemukan!\n";
        }
    }
}
