<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Book;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    public function index(Request $request): JsonResponse
    {
        $search = $request->string('search')->toString();
        $books = Book::with('category')
            ->when($search, function ($query, $searchTerm) {
                $query->where(function ($innerQuery) use ($searchTerm) {
                    $innerQuery
                        ->where('title', 'like', "%{$searchTerm}%")
                        ->orWhere('author', 'like', "%{$searchTerm}%")
                        ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            })
            ->latest()
            ->paginate(12);

        return response()->json([
            'data' => $books->getCollection()->map(fn (Book $book) => $this->transformBook($book)),
            'meta' => [
                'current_page' => $books->currentPage(),
                'last_page' => $books->lastPage(),
                'per_page' => $books->perPage(),
                'total' => $books->total(),
            ],
        ]);
    }

    public function show(Book $book): JsonResponse
    {
        return response()->json([
            'data' => $this->transformBook($book->load('category')),
        ]);
    }

    protected function transformBook(Book $book): array
    {
        return [
            'id' => $book->id,
            'title' => $book->title,
            'slug' => $book->slug,
            'author' => $book->author,
            'description' => $book->description,
            'source' => $book->source,
            'access_type' => $book->access_type,
            'price' => $book->price,
            'formatted_price' => $book->formatted_price,
            'cover_url' => $book->cover_url,
            'preview_url' => $book->preview_url,
            'google_books_id' => $book->google_books_id,
            'google_info_link' => $book->google_info_link,
            'google_preview_link' => $book->google_preview_link,
            'category' => $book->category ? [
                'id' => $book->category->id,
                'name' => $book->category->name,
                'slug' => $book->category->slug,
            ] : null,
            'views' => $book->views,
            'downloads' => $book->downloads,
            'is_google_book' => $book->is_google_book,
            'is_paid' => $book->is_paid,
            'created_at' => $book->created_at?->toISOString(),
            'updated_at' => $book->updated_at?->toISOString(),
        ];
    }
}
