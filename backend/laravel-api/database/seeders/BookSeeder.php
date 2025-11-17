<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::insert([
            [
                'judul'   => 'Laskar Pelangi',
                'penulis' => 'Andrea Hirata',
                'penerbit' => 'Bentang Pustaka',
                'tahun' => 2005,
                'halaman' => 529,
                'kategori' => 'Fiksi',
                'isbn' => '9789793062792',
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul'   => 'Bumi Manusia',
                'penulis' => 'Pramoedya Ananta Toer',
                'penerbit' => 'Lentera Dipantara',
                'tahun' => 1980,
                'halaman' => 535,
                'kategori' => 'Novel',
                'isbn' => '9786027572394',
                'status' => 'Tersedia',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'judul'   => 'Negeri 5 Menara',
                'penulis' => 'Ahmad Fuadi',
                'penerbit' => 'Gramedia',
                'tahun' => 2009,
                'halaman' => 423,
                'kategori' => 'Fiksi',
                'isbn' => '9789792268843',
                'status' => 'Dipinjam',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
