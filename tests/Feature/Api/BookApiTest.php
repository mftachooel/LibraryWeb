<?php

namespace Tests\Feature\Api;

use App\Models\Book;
use App\Models\Category;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_books_from_the_database(): void
    {
        $category = Category::create([
            'name' => 'Teknologi',
            'description' => 'Buku teknologi',
        ]);

        $book = Book::create([
            'title' => 'Atomic Habits',
            'author' => 'James Clear',
            'description' => 'Panduan membangun kebiasaan kecil yang konsisten.',
            'category_id' => $category->id,
            'pdf_file' => 'books/pdfs/atomic-habits.pdf',
            'access_type' => 'free',
            'price' => 0,
        ]);

        $response = $this->getJson('/api/books');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.id', $book->id)
            ->assertJsonPath('data.0.title', 'Atomic Habits')
            ->assertJsonPath('data.0.category.name', 'Teknologi');
    }

    public function test_it_returns_a_single_book_detail(): void
    {
        $category = Category::create([
            'name' => 'Novel',
            'description' => 'Koleksi novel',
        ]);

        $book = Book::create([
            'title' => 'Laut Bercerita',
            'author' => 'Leila S. Chudori',
            'description' => 'Novel sejarah Indonesia.',
            'category_id' => $category->id,
            'pdf_file' => 'books/pdfs/laut-bercerita.pdf',
            'access_type' => 'paid',
            'price' => 50000,
        ]);

        $response = $this->getJson("/api/books/{$book->slug}");

        $response
            ->assertOk()
            ->assertJsonPath('data.slug', $book->slug)
            ->assertJsonPath('data.formatted_price', 'Rp 50.000')
            ->assertJsonPath('data.is_paid', true);
    }
}
