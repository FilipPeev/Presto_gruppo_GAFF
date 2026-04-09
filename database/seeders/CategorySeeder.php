<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Tecnologia',
                'img' => '/storage/media/tecnologia.webp'
            ],
            [
                'name' => 'Salute',
                'img' => '/storage/media/salute.webp'
            ],
            [
                'name' => 'Sport',
                'img' => '/storage/media/sport.webp'
            ],
            [
                'name' => 'Scienza',
                'img' => '/storage/media/scienza.webp'
            ],
            [
                'name' => 'Videogiochi',
                'img' => '/storage/media/videogiochi.webp'
            ],
            [
                'name' => 'Intrattenimento',
                'img' => '/storage/media/intrattenimento.webp'
            ],
            [
                'name' => 'Cucina',
                'img' => '/storage/media/cucina.webp'
            ],
            [
                'name' => 'Viaggi',
                'img' => '/storage/media/viaggi.webp'
            ],
            [
                'name' => 'Musica',
                'img' => '/storage/media/musica.webp'
            ],
            [
                'name' => 'Abbigliamento',
                'img' => '/storage/media/abbigliamento.webp'
            ],
            [
                'name' => 'Libri',
                'img' => '/storage/media/libri.webp'
            ],
            [
                'name' => 'Arte',
                'img' => '/storage/media/arte.webp'
            ],

        ]);
    }
}
