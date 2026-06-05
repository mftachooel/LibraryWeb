<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Services\GoogleBooksService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use RuntimeException;

class GoogleBooksController extends Controller
{
    public function __construct(protected GoogleBooksService $googleBooks) {}

    public function search(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'q' => ['required', 'string', 'min:2', 'max:255'],
            'max_results' => ['nullable', 'integer', 'min:1', 'max:20'],
        ]);

        try {
            return response()->json([
                'data' => $this->googleBooks->search(
                    $validated['q'],
                    (int) ($validated['max_results'] ?? 8)
                ),
            ]);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 503);
        }
    }

    public function show(string $volumeId): JsonResponse
    {
        try {
            $book = $this->googleBooks->find($volumeId);
        } catch (RuntimeException $exception) {
            return response()->json([
                'message' => $exception->getMessage(),
            ], 503);
        }

        if (! $book) {
            return response()->json([
                'message' => 'Buku Google Books tidak ditemukan.',
            ], 404);
        }

        return response()->json([
            'data' => $book,
        ]);
    }
}
