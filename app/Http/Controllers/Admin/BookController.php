<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Book;
use App\Models\Category;
use App\Services\GoogleBooksService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use RuntimeException;

class BookController extends Controller
{
    public function __construct(protected GoogleBooksService $googleBooks) {}

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();

        return view('admin.books.index', [
            'books' => Book::with('category')
                ->when($search, function ($query, $searchTerm) {
                    $query->where(function ($innerQuery) use ($searchTerm) {
                        $innerQuery
                            ->where('title', 'like', "%{$searchTerm}%")
                            ->orWhere('author', 'like', "%{$searchTerm}%");
                    });
                })
                ->latest()
                ->paginate(10)
                ->withQueryString(),
            'search' => $search,
        ]);
    }

    public function create(): View
    {
        return view('admin.books.create', [
            'book' => new Book(['source' => 'local']),
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function searchGoogleBooks(Request $request): JsonResponse
    {
        $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:255'],
        ]);

        try {
            return response()->json(
                $this->googleBooks->search($request->string('q')->toString())
            );
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 503);
        }
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $this->validateRequest($request);
        $validated = $this->preparePayload($validated, $request);

        Book::create($validated);

        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil ditambahkan.');
    }

    public function edit(Book $book): View
    {
        return view('admin.books.edit', [
            'book' => $book,
            'categories' => Category::orderBy('name')->get(),
        ]);
    }

    public function update(Request $request, Book $book): RedirectResponse
    {
        $validated = $this->validateRequest($request, $book->id);
        $validated = $this->preparePayload($validated, $request, $book);

        $book->update($validated);

        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil diperbarui.');
    }

    public function destroy(Book $book): RedirectResponse
    {
        if ($book->cover && $book->source !== 'google_books') {
            Storage::disk('public')->delete($book->cover);
        }

        if ($book->pdf_file) {
            Storage::disk('public')->delete($book->pdf_file);
        }

        $book->delete();

        return redirect()->route('admin.books.index')->with('status', 'Buku berhasil dihapus.');
    }

    protected function validateRequest(Request $request, ?int $bookId = null): array
    {
        return $request->validate([
            'title' => ['required', 'string', 'max:255'],
            'author' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'access_type' => ['required', 'in:free,paid'],
            'price' => ['nullable', 'integer', 'min:0'],
            'source' => ['nullable', 'in:local,google_books'],
            'google_books_id' => ['nullable', 'string', 'max:255', 'unique:books,google_books_id,'.($bookId ?: 'NULL').',id'],
            'google_preview_link' => ['nullable', 'url'],
            'google_info_link' => ['nullable', 'url'],
            'google_thumbnail' => ['nullable', 'url'],
            'category_id' => ['required', 'exists:categories,id'],
            'cover' => ['nullable', 'image', 'max:2048'],
            'pdf_file' => [
                ($bookId || $request->input('source') === 'google_books') ? 'nullable' : 'required',
                'file',
                'mimes:pdf',
                'max:10240',
            ],
        ]);
    }

    protected function preparePayload(array $validated, Request $request, ?Book $book = null): array
    {
        $validated['source'] = $validated['source'] ?? 'local';
        $validated['price'] = ($validated['access_type'] ?? 'free') === 'paid'
            ? (int) ($validated['price'] ?? 0)
            : 0;

        if ($validated['source'] === 'google_books') {
            if ($book && $book->cover && $book->source !== 'google_books') {
                Storage::disk('public')->delete($book->cover);
            }

            if ($book && $book->pdf_file && $book->source !== 'google_books') {
                Storage::disk('public')->delete($book->pdf_file);
            }

            $validated['cover'] = null;
            $validated['pdf_file'] = null;

            return $validated;
        }

        $validated['google_books_id'] = null;
        $validated['google_preview_link'] = null;
        $validated['google_info_link'] = null;
        $validated['google_thumbnail'] = null;

        if ($request->hasFile('cover')) {
            if ($book?->cover) {
                Storage::disk('public')->delete($book->cover);
            }

            $validated['cover'] = $request->file('cover')->store('books/covers', 'public');
        }

        if ($request->hasFile('pdf_file')) {
            if ($book?->pdf_file) {
                Storage::disk('public')->delete($book->pdf_file);
            }

            $validated['pdf_file'] = $request->file('pdf_file')->store('books/pdfs', 'public');
        }

        return $validated;
    }
}
