<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Shelf;

class ShelfSeeder extends Seeder
{
    public function run(): void
    {
        $shelves = [
            ['name' => 'Rak A', 'code' => 'A', 'location' => 'Lantai 1 - Kiri', 'capacity' => 100],
            ['name' => 'Rak B', 'code' => 'B', 'location' => 'Lantai 1 - Kanan', 'capacity' => 100],
            ['name' => 'Rak C', 'code' => 'C', 'location' => 'Lantai 2 - Kiri', 'capacity' => 150],
            ['name' => 'Rak D', 'code' => 'D', 'location' => 'Lantai 2 - Kanan', 'capacity' => 150],
            ['name' => 'Rak E', 'code' => 'E', 'location' => 'Lantai 3 - Referensi', 'capacity' => 80],
            ['name' => 'Rak F', 'code' => 'F', 'location' => 'Lantai 3 - Anak', 'capacity' => 50],
        ];

        foreach ($shelves as $shelf) {
            Shelf::create($shelf);
        }
    }
}
