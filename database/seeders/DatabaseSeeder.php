<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Book;
use App\Models\Student;
use App\Models\Borrow;
use Carbon\Carbon;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Create Students
        $s1 = Student::create(['name' => 'Alice Johnson', 'student_id' => 'S1001', 'email' => 'alice@example.com']);
        $s2 = Student::create(['name' => 'Bob Smith', 'student_id' => 'S1002', 'email' => 'bob@example.com']);
        $s3 = Student::create(['name' => 'Charlie Brown', 'student_id' => 'S1003', 'email' => 'charlie@example.com']);
        $s4 = Student::create(['name' => 'Diana Prince', 'student_id' => 'S1004', 'email' => 'diana@example.com']);

        // 2. Create Books
        $books = [
            ['title' => 'The Great Gatsby', 'author' => 'F. Scott Fitzgerald', 'isbn' => '9780743273565'],
            ['title' => 'To Kill a Mockingbird', 'author' => 'Harper Lee', 'isbn' => '9780061120084'],
            ['title' => '1984', 'author' => 'George Orwell', 'isbn' => '9780451524935'],
            ['title' => 'Pride and Prejudice', 'author' => 'Jane Austen', 'isbn' => '9780141439518'],
            ['title' => 'The Catcher in the Rye', 'author' => 'J.D. Salinger', 'isbn' => '9780316769480'],
            ['title' => 'The Hobbit', 'author' => 'J.R.R. Tolkien', 'isbn' => '9780547928227'],
            ['title' => 'Fahrenheit 451', 'author' => 'Ray Bradbury', 'isbn' => '9781451673319'],
            ['title' => 'Moby Dick', 'author' => 'Herman Melville', 'isbn' => '9781503280786'],
            ['title' => 'War and Peace', 'author' => 'Leo Tolstoy', 'isbn' => '9780199232765'],
            ['title' => 'The Odyssey', 'author' => 'Homer', 'isbn' => '9780140268867'],
        ];

        foreach ($books as $b) {
            Book::create($b);
        }

        // 3. Create History (Returned Books)
        // Alice returned Gatsby
        $b1 = Book::where('title', 'The Great Gatsby')->first();
        Borrow::create([
            'book_id' => $b1->id,
            'student_id' => $s1->id,
            'borrow_date' => Carbon::now()->subDays(10),
            'return_date' => Carbon::now()->subDays(2),
        ]);
        // Bob returned 1984
        $b3 = Book::where('title', '1984')->first();
        Borrow::create([
            'book_id' => $b3->id,
            'student_id' => $s2->id,
            'borrow_date' => Carbon::now()->subDays(15),
            'return_date' => Carbon::now()->subDays(5),
        ]);

        // 4. Create Active Borrows
        // Alice borrows To Kill a Mockingbird and 1984
        $b2 = Book::where('title', 'To Kill a Mockingbird')->first();
        $this->checkout($b2, $s1);
        
        $this->checkout($b3, $s1); // Borrowing 1984 again

        // Charlie borrows The Hobbit
        $b6 = Book::where('title', 'The Hobbit')->first();
        $this->checkout($b6, $s3);

        // Diana borrows nothing (Active: 0)
    }

    private function checkout($book, $student)
    {
        Borrow::create([
            'book_id' => $book->id,
            'student_id' => $student->id,
            'borrow_date' => Carbon::now(),
        ]);
        $book->update(['status' => 'borrowed']);
    }
}
