<x-app-layout>
    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex min-h-[420px] items-center justify-center rounded-xl border border-dashed border-slate-300 bg-slate-50 p-8">
                @if ($book->cover_url)
                    <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="max-h-[420px] rounded-xl object-cover shadow-sm">
                @else
                    <div class="text-center">
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">No Cover</p>
                        <h2 class="mt-4 text-3xl font-semibold text-slate-900">{{ $book->title }}</h2>
                        <p class="mt-2 text-slate-500">{{ $book->author }}</p>
                    </div>
                @endif
            </div>
        </section>

        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex flex-wrap items-center gap-2">
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">{{ $book->category->name }}</p>
                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $book->is_google_book ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                    {{ $book->is_google_book ? 'Sumber: Google Books' : 'Original Novel / Local Book' }}
                </span>
            </div>
            <h1 class="mt-3 font-['Plus_Jakarta_Sans'] text-4xl font-semibold text-slate-900">{{ $book->title }}</h1>
            <p class="mt-3 text-lg text-slate-600">{{ $book->author }}</p>

            <div class="mt-6 flex flex-wrap gap-3 text-sm">
                <span class="rounded-full border border-slate-300 px-4 py-2 text-slate-600">{{ $book->views }} views</span>
                <span class="rounded-full border border-slate-300 px-4 py-2 text-slate-600">{{ $book->downloads }} downloads</span>
                <span class="rounded-full border border-slate-300 px-4 py-2 text-slate-600">⭐ {{ number_format($book->average_rating, 1) }}/5</span>
                <span class="rounded-full border px-4 py-2 {{ $book->is_paid ? 'border-amber-200 bg-amber-50 text-amber-700' : 'border-emerald-200 bg-emerald-50 text-emerald-700' }}">
                    {{ $book->is_paid ? 'Berbayar • '.$book->formatted_price : 'Gratis' }}
                </span>
            </div>

            <p class="mt-6 text-sm leading-8 text-slate-600">{{ $book->description }}</p>

            @if ($book->is_google_book)
                <div class="mt-4 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-700">
                    Cover dan preview buku ini diambil dari Google Books secara resmi. Isi lengkap mengikuti ketersediaan preview dari Google.
                </div>
            @else
                <div class="mt-4 rounded-xl border border-violet-200 bg-violet-50 px-4 py-3 text-sm text-violet-700">
                    Buku kategori hiburan dan konten lokal di koleksi ini menggunakan cover serta isi original yang dibuat khusus untuk aplikasi demo.
                </div>
            @endif

            <div class="mt-8 flex flex-wrap gap-3">
                @auth
                    @php($canAccess = $book->canBeAccessedBy(auth()->user()))
                    @if ($canAccess)
                        <a href="{{ route('books.read', $book) }}" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">
                            {{ $book->is_google_book ? 'Baca Preview Google' : 'Baca Online' }}
                        </a>
                        <a href="{{ route('books.download', $book) }}" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700">
                            {{ $book->is_google_book ? 'Buka di Google Books' : 'Download PDF' }}
                        </a>
                    @else
                        <form method="POST" action="{{ route('books.purchase', $book) }}">
                            @csrf
                            <button class="rounded-lg bg-amber-500 px-5 py-3 text-sm font-medium text-white transition hover:bg-amber-600">
                                Beli Buku • {{ $book->formatted_price }}
                            </button>
                        </form>
                    @endif
                    @if ($book->is_google_book && $book->google_info_link)
                        <a href="{{ $book->google_info_link }}" target="_blank" rel="noopener noreferrer" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700">
                            Lihat Sumber Google
                        </a>
                    @endif
                    <form method="POST" action="{{ route('books.bookmark', $book) }}">
                        @csrf
                        <button class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700">
                            {{ auth()->user()->hasBookmarked($book->id) ? 'Hapus Bookmark' : 'Tambah Bookmark' }}
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">
                        {{ $book->is_paid ? 'Login untuk Membeli' : ($book->is_google_book ? 'Login untuk Preview Google' : 'Login untuk Membaca') }}
                    </a>
                @endauth
            </div>
        </section>
    </div>

    <div class="mt-8 grid gap-6 lg:grid-cols-[1fr_0.9fr]">
        <section class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <div class="flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Rating & Review</h2>
                    <p class="text-sm text-slate-500">User dapat memberi nilai dan ulasan setelah login.</p>
                </div>
            </div>

            @auth
                <form method="POST" action="{{ route('books.rate', $book) }}" class="mt-6 space-y-4 rounded-xl border border-slate-200 bg-slate-50 p-5">
                    @csrf
                    <div>
                        <label for="rating" class="mb-2 block text-sm font-medium text-slate-700">Rating</label>
                        <select id="rating" name="rating" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none">
                            @for ($star = 5; $star >= 1; $star--)
                                <option value="{{ $star }}" @selected(old('rating', $userRating?->rating) == $star)>{{ $star }} Bintang</option>
                            @endfor
                        </select>
                    </div>
                    <div>
                        <label for="review" class="mb-2 block text-sm font-medium text-slate-700">Review</label>
                        <textarea id="review" name="review" rows="4" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none">{{ old('review', $userRating?->review) }}</textarea>
                    </div>
                    <button class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">Simpan Review</button>
                </form>
            @endauth

            <div class="mt-6 space-y-4">
                @forelse ($book->ratings as $rating)
                    <article class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                        <div class="flex items-center justify-between gap-3">
                            <div>
                                <p class="font-semibold text-slate-900">{{ $rating->user->name }}</p>
                                <p class="text-sm text-slate-500">{{ $rating->created_at->diffForHumans() }}</p>
                            </div>
                            <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">{{ $rating->rating }}/5</span>
                        </div>
                        @if ($rating->review)
                            <p class="mt-4 text-sm leading-7 text-slate-600">{{ $rating->review }}</p>
                        @endif
                    </article>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Belum ada review untuk buku ini.</p>
                @endforelse
            </div>
        </section>

        <aside class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
            <h2 class="text-2xl font-semibold text-slate-900">Buku Terkait</h2>
            <div class="mt-6 space-y-4">
                @forelse ($relatedBooks as $relatedBook)
                    <a href="{{ route('books.show', $relatedBook) }}" class="block rounded-xl border border-slate-200 bg-slate-50 p-5 transition hover:bg-slate-100">
                        <p class="font-semibold text-slate-900">{{ $relatedBook->title }}</p>
                        <p class="mt-1 text-sm text-slate-500">{{ $relatedBook->author }}</p>
                        <p class="mt-3 text-xs uppercase tracking-[0.15em] text-slate-500">{{ $relatedBook->category->name }}</p>
                    </a>
                @empty
                    <p class="rounded-xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Belum ada buku lain pada kategori ini.</p>
                @endforelse
            </div>
        </aside>
    </div>
</x-app-layout>
