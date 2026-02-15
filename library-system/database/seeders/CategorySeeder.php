<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            ['name' => 'Fiksi', 'code' => 'FIK', 'description' => 'Buku fiksi dan novel'],
            ['name' => 'Non-Fiksi', 'code' => 'NON', 'description' => 'Buku non-fiksi'],
            ['name' => 'Teknologi', 'code' => 'TEK', 'description' => 'Buku teknologi dan komputer'],
            ['name' => 'Sains', 'code' => 'SCI', 'description' => 'Buku sains dan ilmu pengetahuan'],
            ['name' => 'Sejarah', 'code' => 'SEJ', 'description' => 'Buku sejarah'],
            ['name' => 'Biografi', 'code' => 'BIO', 'description' => 'Buku biografi'],
            ['name' => 'Referensi', 'code' => 'REF', 'description' => 'Buku referensi dan kamus'],
            ['name' => 'Anak-Anak', 'code' => 'ANK', 'description' => 'Buku anak-anak'],
        ];

        foreach ($categories as $category) {
            Category::create($category);
        }
    }
}
