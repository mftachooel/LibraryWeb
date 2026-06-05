<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ClearBooksSeeder extends Seeder
{
    /**
     * Remove all books and related data + files created by the demo seeder.
     */
    public function run(): void
    {
        // Remove pivot / related tables first to avoid FK issues.
        foreach (['book_purchases', 'bookmarks', 'reading_histories', 'ratings'] as $table) {
            if (SchemaHasTable($table)) {
                DB::table($table)->delete();
            }
        }

        // Delete any stored book files under storage/app/public/books
        // (covers and pdfs are stored under 'books/...' by BookSeeder)
        try {
            Storage::disk('public')->deleteDirectory('books');
        } catch (\Throwable $e) {
            // ignore storage errors
        }

        // Finally delete book records
        Book::query()->delete();
    }
}

/**
 * Helper to check if a table exists without booting Schema facade.
 */
function SchemaHasTable(string $table): bool
{
    try {
        return \Illuminate\Support\Facades\Schema::hasTable($table);
    } catch (\Throwable $e) {
        return false;
    }
}
