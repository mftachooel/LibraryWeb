<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2">
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">{{ $book->is_google_book ? 'Google Books Preview' : 'PDF Viewer' }}</p>
            <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-semibold text-slate-900">{{ $book->title }}</h1>
            <p class="text-sm text-slate-500">{{ $book->author }} • {{ $book->category->name }}</p>
        </div>
    </x-slot>

    <div class="space-y-6">
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('books.show', $book) }}" class="rounded-lg border border-slate-300 px-4 py-3 text-sm font-medium text-slate-700">Kembali ke detail</a>
            <a href="{{ route('books.download', $book) }}" class="rounded-lg bg-blue-600 px-4 py-3 text-sm font-medium text-white">
                {{ $book->is_google_book ? 'Buka di Google Books' : 'Download PDF' }}
            </a>
            <span class="rounded-lg px-4 py-3 text-sm font-medium {{ $book->is_paid ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                {{ $book->is_paid ? 'Akses berbayar aktif' : 'Buku gratis' }}
            </span>
        </div>

        @if ($book->preview_url)
            <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
                <iframe src="{{ $book->preview_url }}" class="h-[75vh] w-full bg-white" title="Viewer {{ $book->title }}"></iframe>
            </div>
        @else
            <div class="rounded-2xl border border-dashed border-slate-300 bg-white p-10 text-center">
                <p class="text-lg font-semibold text-slate-900">Preview tidak tersedia</p>
                <p class="mt-2 text-sm text-slate-500">Google Books tidak menyediakan preview embed untuk buku ini.</p>
            </div>
        @endif
    </div>
</x-app-layout>
