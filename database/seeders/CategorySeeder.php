<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'description' => 'Novel dan cerita fiksi'],
            ['name' => 'Sains', 'description' => 'Buku ilmu pengetahuan alam'],
            ['name' => 'Sejarah', 'description' => 'Sejarah nasional dan dunia'],
            ['name' => 'Teknologi', 'description' => 'Pemrograman, AI, dan jaringan'],
            ['name' => 'Sastra', 'description' => 'Puisi, esai, dan karya sastra'],
        ];

        foreach ($categories as $cat) {
            Category::create($cat);
        }
    }
}
