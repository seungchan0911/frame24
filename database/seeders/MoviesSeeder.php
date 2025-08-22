<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\Seeder;

class MoviesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('movies')->insert([
            [
                'title' => 'Superman',
                'price' => 14000,
                'image_path'   => 'img/movie/Superman.png'
            ],
            [
                'title' => 'Jurassic World: Rebirth',
                'price' => 14000,
                'image_path'   => 'img/movie/Jurassic World- Rebirth.png'
            ],
            [
                'title' => 'F1 The Movie',
                'price' => 14000,
                'image_path'   => 'img/movie/F1 The Movie.png'
            ],
            [
                'title' => 'Noise',
                'price' => 14000,
                'image_path'   => 'img/movie/Noise.png'
            ],
            [
                'title' => 'Omniscient Reader',
                'price' => 14000,
                'image_path'   => 'img/movie/Omniscient Reader.png'
            ],
            [
                'title' => 'Detective Conan the Movie: One-Eyed Flashback',
                'price' => 14000,
                'image_path'   => 'img/movie/Detective Conan the Movie- One-Eyed Flashback.png'
            ],
        ]);
    }
}
