<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $books = [
            [
                'isbn' => '9786020305607',
                'title' => 'Bumi Manusia',
                'author' => 'Pramoedya Ananta Toer',
                'publisher' => 'Lentera Dipantara',
                'cover_url' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1565658920i/1398034.jpg',
                'genre' => json_encode(['Historical Fiction', 'Indonesian Literature']),
                'slug' => 'bumi-manusia',
            ],
            [
                'isbn' => '9786022916857',
                'title' => 'Cantik Itu Luka',
                'author' => 'Eka Kurniawan',
                'publisher' => 'Gramedia Pustaka Utama',
                'cover_url' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1480170068i/26846046.jpg',
                'genre' => json_encode(['Magical Realism', 'Fiction']),
                'slug' => 'cantik-itu-luka',
            ],
            [
                'isbn' => '9786020324783',
                'title' => 'Hujan',
                'author' => 'Tere Liye',
                'publisher' => 'Gramedia Pustaka Utama',
                'cover_url' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1453024888i/28585489.jpg',
                'genre' => json_encode(['Science Fiction', 'Romance']),
                'slug' => 'hujan',
            ],
            [
                'isbn' => '9786020312582',
                'title' => 'Rindu',
                'author' => 'Tere Liye',
                'publisher' => 'Republika',
                'cover_url' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1413106180i/23356499.jpg',
                'genre' => json_encode(['Historical Fiction', 'Romance']),
                'slug' => 'rindu',
            ],
             [
                'isbn' => '9781408855652',
                'title' => 'Harry Potter and the Philosopher\'s Stone',
                'author' => 'J.K. Rowling',
                'publisher' => 'Bloomsbury',
                'cover_url' => 'https://images-na.ssl-images-amazon.com/images/S/compressed.photo.goodreads.com/books/1474154022i/3.jpg',
                'genre' => json_encode(['Fantasy', 'Young Adult']),
                'slug' => 'harry-potter-and-the-philosophers-stone',
            ],
        ];

        foreach ($books as $book) {
            \App\Models\Book::create($book);
        }
    }
}
