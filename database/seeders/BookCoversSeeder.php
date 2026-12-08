<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;

class BookCoversSeeder extends Seeder
{
    private const COVERS = [
        'Absolute Justice' => 'images/covers/01_absolute_justice.jpg',
        'Cinderella Addiction' => 'images/covers/02_cinderella_addiction.jpg',
        'The Dead Returns' => 'images/covers/03_the_dead_returns.jpg',
        'Holy Mother' => 'images/covers/04_holy_mother.jpg',
        'Scheduled Suicide Day' => 'images/covers/05_scheduled_suicide_day.jpg',
        'Girls in The Dark' => 'images/covers/06_girls_in_the_dark.jpg',
        'Real Face' => 'images/covers/07_real_face.jpg',
        'Weathering With You' => 'images/covers/08_weathering_with_you.jpg',
        'Your Name' => 'images/covers/09_kimino_nawa.jpg',
        'Be With You' => 'images/covers/10_be_with_you.jpg',
        'The Anatomical Shape of a Heart' => 'images/covers/11_anatomical_shape_of_a_heart.jpg',
        'Penance' => 'images/covers/12_penance.jpg',
        'Confessions' => 'images/covers/13_confession.jpg',
        'Epiphany' => 'images/covers/14_epiphany.jpg',
        'Second Sister' => 'images/covers/15_second_sister.jpg',
        'My Brilliant Life' => 'images/covers/16_my_brilliant_life.jpg',
        'Bumi' => 'images/covers/17_bumi.jpg',
        'Laut Bercerita' => 'images/covers/18_laut_bercerita.jpg',
        'Dallergut: Toko Penjual Mimpi' => 'images/covers/19_dallergurt.jpg',
        'The Frozen Dead' => 'images/covers/20_frozen_dead_glace.jpg',
    ];

    public function run(): void
    {
        foreach (self::COVERS as $title => $path) {
            Book::where('title', $title)->update(['cover_url' => $path]);
        }
    }
}
