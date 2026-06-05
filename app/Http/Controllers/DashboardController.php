<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Category;
use App\Models\ReadingHistory;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $user = request()->user();

        if ($user->isAdmin()) {
            return view('dashboard', [
                'mode' => 'admin',
                'stats' => [
                    'books' => Book::count(),
                    'categories' => Category::count(),
                    'users' => User::where('role', 'user')->count(),
                    'downloads' => Book::sum('downloads'),
                ],
                'recentBooks' => Book::with('category')->latest()->take(5)->get(),
                'popularBooks' => Book::with('category')->orderByDesc('views')->take(5)->get(),
                'latestUsers' => User::latest()->take(5)->get(),
            ]);
        }

        return view('dashboard', [
            'mode' => 'user',
            'stats' => [
                'bookmarks' => $user->bookmarks()->count(),
                'history' => $user->readingHistories()->count(),
                'reviews' => $user->ratings()->count(),
                'catalog' => Book::count(),
            ],
            'bookmarks' => $user->bookmarks()->with('category')->latest('bookmarks.created_at')->take(6)->get(),
            'histories' => ReadingHistory::with('book.category')
                ->where('user_id', $user->id)
                ->latest('read_at')
                ->take(6)
                ->get(),
            'recommendedBooks' => Book::with('category')->latest()->take(6)->get(),
        ]);
    }
}
