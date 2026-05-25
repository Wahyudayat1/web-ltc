<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Column;

class UpdateBabak2ExcerptSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $column = Column::where('slug', 'perjalanan-ltc-babak-2')->first();
        
        if ($column) {
            $column->excerpt = 'Perjalanan LTC Selanjutnya';
            $column->save();
            
            echo "Excerpt kolom Perjalanan LTC Babak 2 berhasil diupdate!\n";
        } else {
            echo "Kolom tidak ditemukan!\n";
        }
    }
}
