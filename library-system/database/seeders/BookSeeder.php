<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Category;
use App\Models\Shelf;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = Category::all();
        $shelves = Shelf::all();

        if ($categories->isEmpty() || $shelves->isEmpty()) {
            $this->command->warn('Please run CategorySeeder and ShelfSeeder first!');
            return;
        }

        $techCat = $categories->where('name', 'Teknologi')->first()->id ?? 1;

        $books = [
            [
                'title' => 'Clean Code: A Handbook of Agile Software Craftsmanship',
                'author' => 'Robert C. Martin',
                'isbn' => '9780132350884',
                'publisher' => 'Prentice Hall',
                'year' => 2008,
                'barcode' => 'BC001',
                'stock' => 5,
                'available' => 5,
                'description' => 'A handbook on agile software craftsmanship for writing clean, maintainable code.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'The Pragmatic Programmer',
                'author' => 'Andrew Hunt, David Thomas',
                'isbn' => '9780201616224',
                'publisher' => 'Addison-Wesley',
                'year' => 1999,
                'barcode' => 'BC002',
                'stock' => 3,
                'available' => 3,
                'description' => 'One of the most significant books in computer programming.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Introduction to Algorithms',
                'author' => 'Thomas H. Cormen',
                'isbn' => '9780262033848',
                'publisher' => 'MIT Press',
                'year' => 2009,
                'barcode' => 'BC003',
                'stock' => 4,
                'available' => 4,
                'description' => 'Comprehensive introduction to algorithms combining rigor and comprehensiveness.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Design Patterns',
                'author' => 'Erich Gamma, Richard Helm',
                'isbn' => '9780201633610',
                'publisher' => 'Addison-Wesley',
                'year' => 1994,
                'barcode' => 'BC004',
                'stock' => 3,
                'available' => 3,
                'description' => 'Catalog of simple and succinct solutions for object-oriented software design.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Head First Java',
                'author' => 'Kathy Sierra, Bert Bates',
                'isbn' => '9780596009205',
                'publisher' => 'O\'Reilly Media',
                'year' => 2005,
                'barcode' => 'BC005',
                'stock' => 6,
                'available' => 6,
                'description' => 'Brain-friendly guide to learning Java programming language.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'JavaScript: The Good Parts',
                'author' => 'Douglas Crockford',
                'isbn' => '9780596517748',
                'publisher' => 'O\'Reilly Media',
                'year' => 2008,
                'barcode' => 'BC006',
                'stock' => 4,
                'available' => 4,
                'description' => 'A guide to the good parts of JavaScript programming language.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'The Art of Computer Programming',
                'author' => 'Donald E. Knuth',
                'isbn' => '9780201896831',
                'publisher' => 'Addison-Wesley',
                'year' => 1997,
                'barcode' => 'BC007',
                'stock' => 2,
                'available' => 2,
                'description' => 'The bible of all fundamental algorithms and data structures.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Python Crash Course',
                'author' => 'Eric Matthes',
                'isbn' => '9781593279288',
                'publisher' => 'No Starch Press',
                'year' => 2019,
                'barcode' => 'BC008',
                'stock' => 7,
                'available' => 7,
                'description' => 'Fast-paced, no-nonsense guide to programming in Python.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Database System Concepts',
                'author' => 'Abraham Silberschatz',
                'isbn' => '9780073523323',
                'publisher' => 'McGraw-Hill',
                'year' => 2010,
                'barcode' => 'BC009',
                'stock' => 5,
                'available' => 5,
                'description' => 'Fundamental concepts for designing and implementing database systems.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
            [
                'title' => 'Computer Networks',
                'author' => 'Andrew S. Tanenbaum',
                'isbn' => '9780132126953',
                'publisher' => 'Pearson',
                'year' => 2010,
                'barcode' => 'BC010',
                'stock' => 4,
                'available' => 4,
                'description' => 'Systematic, structured approach to computer networking.',
                'category_id' => $techCat,
                'shelf_id' => $shelves->random()->id,
            ],
        ];

        foreach ($books as $bookData) {
            $bookData['is_available'] = $bookData['stock'] > 0;
            Book::create($bookData);
        }

        $this->command->info('10 books seeded successfully!');
    }
}
