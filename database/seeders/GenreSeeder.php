<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run()
    {
        Genre::insert([
            ['name' => 'Hành động'],
            ['name' => 'Hài hước'],
            ['name' => 'Kinh dị'],
            ['name' => 'Hoạt hình'],
            ['name' => 'Tình cảm'],
        ]);
    }
}
