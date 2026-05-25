<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;

class UpdateBabak1ExcerptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $column = Column::where('slug', 'perjalanan-ltc-babak-1')->first();
        
        if ($column) {
            $column->excerpt = 'Merumuskan Metode Teater Partisipatif';
            $column->save();
            
            echo "Excerpt kolom Perjalanan LTC Babak 1 berhasil diupdate!\n";
        } else {
            echo "Kolom tidak ditemukan!\n";
        }
    }
}
