<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Str;
use RuntimeException;

class GoogleBooksService
{
    public function isConfigured(): bool
    {
        return filled(config('services.google_books.key'));
    }

    public function search(string $query, int $maxResults = 8): array
    {
        $response = $this->request('/volumes', [
            'q' => $query,
            'maxResults' => min($maxResults, 20),
            'printType' => 'books',
        ]);

        return collect($response['items'] ?? [])
            ->map(fn (array $item) => $this->mapVolume($item))
            ->all();
    }

    public function find(string $volumeId): ?array
    {
        $response = $this->request("/volumes/{$volumeId}", [], false);

        if (! $response) {
            return null;
        }

        return $this->mapVolume($response);
    }

    protected function mapVolume(array $item): array
    {
        $info = $item['volumeInfo'] ?? [];
        $access = $item['accessInfo'] ?? [];
        $imageLinks = $info['imageLinks'] ?? [];
        $authors = $info['authors'] ?? [];

        return [
            'id' => $item['id'] ?? null,
            'title' => $info['title'] ?? 'Tanpa Judul',
            'author' => implode(', ', $authors) ?: 'Penulis tidak diketahui',
            'description' => Str::of(strip_tags($info['description'] ?? 'Tidak ada deskripsi dari Google Books.'))
                ->squish()
                ->limit(1200)
                ->toString(),
            'thumbnail' => $imageLinks['thumbnail'] ?? $imageLinks['smallThumbnail'] ?? null,
            'preview_link' => $access['webReaderLink']
                ?? (($item['id'] ?? null) ? "https://books.google.com/books?id={$item['id']}&printsec=frontcover&output=embed" : null),
            'info_link' => $info['infoLink'] ?? null,
            'categories' => $info['categories'] ?? [],
            'page_count' => $info['pageCount'] ?? null,
            'published_date' => $info['publishedDate'] ?? null,
            'average_rating' => $info['averageRating'] ?? null,
            'ratings_count' => $info['ratingsCount'] ?? null,
            'embeddable' => (bool) ($access['embeddable'] ?? false),
            'source' => 'google_books',
        ];
    }

    protected function request(string $path, array $query = [], bool $throwOnFailure = true): ?array
    {
        if (! $this->isConfigured()) {
            throw new RuntimeException('Google Books API key belum dikonfigurasi.');
        }

        try {
            $response = Http::baseUrl('https://www.googleapis.com/books/v1')
                ->timeout(15)
                ->get($path, array_filter([
                    ...$query,
                    'key' => config('services.google_books.key'),
                ]));
        } catch (ConnectionException) {
            throw new RuntimeException('Google Books sedang tidak bisa diakses. Coba lagi sebentar lagi.');
        }

        if ($response->status() === 404 && ! $throwOnFailure) {
            return null;
        }

        try {
            return $response->throw()->json();
        } catch (RequestException) {
            throw new RuntimeException('Gagal mengambil data dari Google Books.');
        }
    }
}
