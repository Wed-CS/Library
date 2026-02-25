<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // User::factory(10)->create();

        User::factory()->create([
            'name' => 'Librarian',
            'email' => 'Librarian@gmail.com',
            'password' => 'Librarian123',
            'role' => 'librarian',
        ]);

        Book::factory()->count(50)->create();
    }
}
