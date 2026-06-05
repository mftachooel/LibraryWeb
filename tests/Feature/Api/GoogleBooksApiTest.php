<?php

namespace Tests\Feature\Api;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class GoogleBooksApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_google_books_search_results(): void
    {
        config()->set('services.google_books.key', 'test-key');

        Http::fake([
            'https://www.googleapis.com/books/v1/volumes*' => Http::response([
                'items' => [
                    [
                        'id' => 'abc123',
                        'volumeInfo' => [
                            'title' => 'Clean Code',
                            'authors' => ['Robert C. Martin'],
                            'description' => 'A handbook of agile software craftsmanship.',
                            'infoLink' => 'https://books.google.com/books?id=abc123',
                            'imageLinks' => [
                                'thumbnail' => 'https://books.google.com/thumbnail.jpg',
                            ],
                        ],
                        'accessInfo' => [
                            'embeddable' => true,
                            'webReaderLink' => 'https://play.google.com/books/reader?id=abc123',
                        ],
                    ],
                ],
            ]),
        ]);

        $response = $this->getJson('/api/google-books?q=clean%20code');

        $response
            ->assertOk()
            ->assertJsonPath('data.0.id', 'abc123')
            ->assertJsonPath('data.0.title', 'Clean Code')
            ->assertJsonPath('data.0.author', 'Robert C. Martin')
            ->assertJsonPath('data.0.source', 'google_books');
    }

    public function test_it_returns_service_unavailable_when_api_key_is_missing(): void
    {
        config()->set('services.google_books.key', null);

        $response = $this->getJson('/api/google-books?q=clean%20code');

        $response
            ->assertStatus(503)
            ->assertJsonPath('message', 'Google Books API key belum dikonfigurasi.');
    }
}
