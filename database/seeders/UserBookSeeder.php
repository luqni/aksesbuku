<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserBookSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $users = \App\Models\User::all();
        $books = \App\Models\Book::all();

        if ($users->isEmpty() || $books->isEmpty()) {
            return;
        }

        foreach ($users as $user) {
            // Assign 1-3 random books to each user
            $booksToAssign = $books->random(rand(1, 3));

            foreach ($booksToAssign as $book) {
                \App\Models\UserBook::create([
                    'user_id' => $user->id,
                    'book_id' => $book->id,
                    'condition' => fake()->randomElement(['new', 'like_new', 'good', 'fair']),
                    'description' => fake()->sentence(),
                    'status' => 'available',
                    'is_barterable' => true,
                ]);
            }
        }
    }
}
