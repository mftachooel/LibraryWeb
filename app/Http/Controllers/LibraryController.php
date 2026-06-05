<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\ReadingHistory;
use App\Models\Rating;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class LibraryController extends Controller
{
    public function home(): View
    {
        $popularBooks = Book::with('category')
            ->withCount('bookmarks')
            ->orderByDesc('views')
            ->orderByDesc('downloads')
            ->take(5)
            ->get();

        $continueReading = auth()->check()
            ? ReadingHistory::with('book.category')
                ->where('user_id', auth()->id())
                ->latest('read_at')
                ->take(3)
                ->get()
            : collect();

        return view('books.index', [
            'featuredBooks' => Book::with('category')->latest()->take(3)->get(),
            'books' => Book::with('category')->latest()->paginate(9),
            'popularBooks' => $popularBooks,
            'continueReading' => $continueReading,
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'filters' => [
                'search' => null,
                'category' => null,
                'access' => null,
            ],
            'isHome' => true,
        ]);
    }

    public function index(Request $request): View
    {
        $search = $request->string('search')->toString();
        $category = $request->string('category')->toString();
        $access = $request->string('access')->toString();

        $books = Book::with('category')
            ->when($search, function ($query, $searchTerm) {
                $query->where(function ($innerQuery) use ($searchTerm) {
                    $innerQuery
                        ->where('title', 'like', "%{$searchTerm}%")
                        ->orWhere('author', 'like', "%{$searchTerm}%")
                        ->orWhere('description', 'like', "%{$searchTerm}%");
                });
            })
            ->when($category, fn ($query, $slug) => $query->whereHas('category', fn ($categoryQuery) => $categoryQuery->where('slug', $slug)))
            ->when($access === 'free', fn ($query) => $query->where('access_type', 'free'))
            ->when($access === 'paid', fn ($query) => $query->where('access_type', 'paid'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('books.index', [
            'featuredBooks' => Book::with('category')->orderByDesc('views')->take(3)->get(),
            'books' => $books,
            'popularBooks' => Book::with('category')->orderByDesc('views')->take(5)->get(),
            'continueReading' => auth()->check()
                ? ReadingHistory::with('book.category')
                    ->where('user_id', auth()->id())
                    ->latest('read_at')
                    ->take(3)
                    ->get()
                : collect(),
            'categories' => Category::withCount('books')->orderBy('name')->get(),
            'filters' => [
                'search' => $search,
                'category' => $category,
                'access' => $access,
            ],
            'isHome' => false,
        ]);
    }

    public function searchSuggestions(Request $request): JsonResponse
    {
        $search = $request->string('q')->trim()->toString();

        if ($search === '') {
            return response()->json([]);
        }

        $results = Book::with('category')
            ->where(function ($query) use ($search) {
                $query
                    ->where('title', 'like', "%{$search}%")
                    ->orWhere('author', 'like', "%{$search}%");
            })
            ->orderByDesc('views')
            ->take(6)
            ->get()
            ->map(fn (Book $book) => [
                'title' => $book->title,
                'author' => $book->author,
                'category' => $book->category?->name,
                'cover_url' => $book->cover_url,
                'source' => $book->source,
                'access_type' => $book->access_type,
                'url' => route('books.show', $book),
            ]);

        return response()->json($results);
    }

    public function show(Book $book): View
    {
        $book->load(['category', 'ratings.user']);

        return view('books.show', [
            'book' => $book,
            'relatedBooks' => Book::with('category')
                ->where('category_id', $book->category_id)
                ->whereKeyNot($book->id)
                ->latest()
                ->take(4)
                ->get(),
            'userRating' => auth()->check()
                ? Rating::where('user_id', auth()->id())->where('book_id', $book->id)->first()
                : null,
        ]);
    }

    public function read(Book $book)
    {
        if ($redirect = $this->redirectIfBookUnavailable($book)) {
            return $redirect;
        }

        $book->incrementViews();

        ReadingHistory::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['read_at' => now()]
        );

        return view('books.read', [
            'book' => $book->load('category'),
        ]);
    }

    public function download(Book $book)
    {
        if ($redirect = $this->redirectIfBookUnavailable($book)) {
            return $redirect;
        }

        if ($book->is_google_book) {
            return redirect($book->google_info_link ?? $book->google_preview_link ?? route('books.show', $book))
                ->with('status', 'Preview buku Google Books dibuka lewat halaman resmi.');
        }

        $book->increment('downloads');

        ReadingHistory::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            ['read_at' => now()]
        );

        return Storage::disk('public')->download($book->pdf_file, "{$book->slug}.pdf");
    }

    public function purchase(Book $book): RedirectResponse
    {
        $user = auth()->user();

        if (! $book->is_paid) {
            return redirect()->route('books.show', $book)->with('status', 'Buku ini gratis dan bisa langsung dibaca.');
        }

        if ($user->hasPurchasedBook($book->id)) {
            return redirect()->route('books.read', $book)->with('status', 'Buku ini sudah Anda beli.');
        }

        $user->purchasedBooks()->attach($book->id, [
            'price' => $book->price,
            'purchased_at' => now(),
        ]);

        return redirect()->route('books.read', $book)->with('status', 'Pembelian berhasil. Buku sekarang bisa Anda baca.');
    }

    public function toggleBookmark(Book $book): RedirectResponse
    {
        $user = auth()->user();

        if ($user->hasBookmarked($book->id)) {
            $user->bookmarks()->detach($book->id);
            $message = 'Bookmark dihapus.';
        } else {
            $user->bookmarks()->attach($book->id);
            $message = 'Buku ditambahkan ke bookmark.';
        }

        return back()->with('status', $message);
    }

    public function rate(Request $request, Book $book): RedirectResponse
    {
        $validated = $request->validate([
            'rating' => ['required', 'integer', 'between:1,5'],
            'review' => ['nullable', 'string', 'max:1000'],
        ]);

        Rating::updateOrCreate(
            ['user_id' => auth()->id(), 'book_id' => $book->id],
            $validated
        );

        return back()->with('status', 'Review berhasil disimpan.');
    }

    protected function redirectIfBookUnavailable(Book $book): ?RedirectResponse
    {
        if ($book->canBeAccessedBy(auth()->user())) {
            return null;
        }

        return redirect()
            ->route('books.show', $book)
            ->with('status', 'Buku ini berbayar. Silakan beli terlebih dahulu untuk membaca atau mengunduh.');
    }
}
