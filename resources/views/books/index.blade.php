<x-app-layout>
    <x-slot name="header">
        <section class="grid gap-6 lg:grid-cols-[1.2fr_0.8fr] lg:items-stretch">
            <div class="rounded-3xl border border-slate-200 bg-gradient-to-br from-blue-600 via-blue-700 to-indigo-700 p-8 text-white shadow-sm animate-[fadeIn_.5s_ease-out]">
                <p class="text-sm uppercase tracking-[0.25em] text-blue-100">PustakaKu</p>
                <h1 class="mt-4 font-['Plus_Jakarta_Sans'] text-4xl font-semibold leading-tight sm:text-5xl">
                    Baca buku digital dengan pengalaman yang cepat, nyaman, dan modern.
                </h1>
                <p class="mt-4 max-w-2xl text-sm leading-7 text-blue-50 sm:text-base">
                    Temukan buku teknologi, bisnis, dan desain. Simpan bookmark, baca online, cek rating, dan lanjutkan bacaan Anda kapan saja.
                </p>

                <div class="mt-8 flex flex-wrap gap-3">
                    <a href="{{ auth()->check() ? route('books.read', $featuredBooks->first() ?? $books->first()) : route('login') }}"
                       class="rounded-xl bg-white px-5 py-3 text-sm font-medium text-blue-700 transition hover:bg-blue-50">
                        Mulai Membaca
                    </a>
                    <a href="#katalog" class="rounded-xl border border-white/30 px-5 py-3 text-sm font-medium text-white transition hover:bg-white/10">
                        Jelajahi Katalog
                    </a>
                </div>

                <div class="mt-10 grid gap-4 sm:grid-cols-3">
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4">
                        <p class="text-2xl font-semibold">{{ $books->total() }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.15em] text-blue-100">Koleksi Buku</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4">
                        <p class="text-2xl font-semibold">{{ $categories->count() }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.15em] text-blue-100">Kategori</p>
                    </div>
                    <div class="rounded-2xl border border-white/15 bg-white/10 px-4 py-4">
                        <p class="text-2xl font-semibold">{{ $popularBooks->count() }}</p>
                        <p class="mt-1 text-xs uppercase tracking-[0.15em] text-blue-100">Populer</p>
                    </div>
                </div>
            </div>

            <div class="rounded-3xl border border-slate-200 bg-white p-6 shadow-sm animate-[fadeIn_.65s_ease-out]">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Pencarian Cepat</p>
                        <h2 class="mt-2 text-2xl font-semibold text-slate-900">Cari buku favorit Anda</h2>
                    </div>
                    <div class="hidden rounded-2xl bg-slate-100 p-3 text-slate-500 sm:block">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6 6a7.5 7.5 0 0 0 10.65 10.65Z" />
                        </svg>
                    </div>
                </div>

                <div class="relative mt-6" x-data="searchBooks()" x-init="init()">
                    <div class="relative">
                        <span class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4 text-slate-400">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-4.35-4.35m0 0A7.5 7.5 0 1 0 6 6a7.5 7.5 0 0 0 10.65 10.65Z" />
                            </svg>
                        </span>
                        <input
                            x-model="query"
                            @input.debounce.300ms="fetchResults"
                            @focus="open = results.length > 0"
                            type="text"
                            placeholder="Cari buku..."
                            class="w-full rounded-2xl border border-slate-300 bg-white py-4 pl-12 pr-4 text-slate-900 focus:border-blue-500 focus:outline-none"
                        >
                    </div>

                    <div x-show="open" x-transition class="absolute z-20 mt-3 w-full overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-lg" style="display: none;">
                        <template x-if="loading">
                            <div class="px-4 py-4 text-sm text-slate-500">Mencari buku...</div>
                        </template>

                        <template x-if="!loading && results.length === 0 && query.length > 0">
                            <div class="px-4 py-4 text-sm text-slate-500">Tidak ada hasil ditemukan.</div>
                        </template>

                        <template x-for="item in results" :key="item.url">
                            <a :href="item.url" class="flex items-center gap-3 border-b border-slate-100 px-4 py-3 transition hover:bg-slate-50">
                                <img :src="item.cover_url || 'https://placehold.co/56x76/e2e8f0/475569?text=Book'" alt="" class="h-16 w-12 rounded-lg object-cover">
                                <div>
                                    <p class="font-medium text-slate-900" x-text="item.title"></p>
                                    <p class="text-sm text-slate-500" x-text="item.author"></p>
                                    <div class="mt-1 flex items-center gap-2">
                                        <p class="text-xs text-blue-600" x-text="item.category"></p>
                                        <span class="rounded-full px-2 py-0.5 text-[10px] font-medium"
                                              :class="item.source === 'google_books' ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600'"
                                              x-text="item.source === 'google_books' ? 'Google Books' : 'Original'">
                                        </span>
                                    </div>
                                </div>
                            </a>
                        </template>
                    </div>

                    <form method="GET" action="{{ route('books.index') }}" class="mt-5 grid gap-3 lg:grid-cols-[1fr_180px_180px_auto]">
                        <input type="hidden" name="search" :value="query">
                        <select name="category" class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none">
                            <option value="">Semua kategori</option>
                            @foreach ($categories as $category)
                                <option value="{{ $category->slug }}" @selected(($filters['category'] ?? null) === $category->slug)>{{ $category->name }}</option>
                            @endforeach
                        </select>
                        <select name="access" class="rounded-xl border border-slate-300 bg-white px-4 py-3 text-sm text-slate-900 focus:border-blue-500 focus:outline-none">
                            <option value="">Gratis & Berbayar</option>
                            <option value="free" @selected(($filters['access'] ?? null) === 'free')>Gratis</option>
                            <option value="paid" @selected(($filters['access'] ?? null) === 'paid')>Berbayar</option>
                        </select>
                        <button class="rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white transition hover:bg-blue-700">Cari Sekarang</button>
                    </form>
                </div>
            </div>
        </section>
    </x-slot>

    <div class="space-y-10">
        @if ($isHome && auth()->check() && $continueReading->isNotEmpty())
            <section class="animate-[fadeIn_.7s_ease-out]">
                <div class="mb-4 flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-semibold text-slate-900">Lanjutkan Membaca</h2>
                        <p class="text-sm text-slate-500">Buku terakhir yang Anda buka.</p>
                    </div>
                </div>
                <div class="grid gap-4 md:grid-cols-3">
                    @foreach ($continueReading as $history)
                    <a href="{{ route('books.read', $history->book) }}" class="group rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <div class="flex gap-4">
                            <img src="{{ $history->book->cover_url ?? 'https://placehold.co/80x112/e2e8f0/475569?text=Book' }}" alt="{{ $history->book->title }}" class="h-28 w-20 rounded-lg object-cover">
                            <div class="min-w-0">
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="text-xs uppercase tracking-[0.15em] text-slate-500">{{ $history->book->category->name }}</p>
                                    <span class="rounded-full px-2 py-0.5 text-[10px] font-medium {{ $history->book->is_google_book ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                                        {{ $history->book->is_google_book ? 'Google Books' : 'Original' }}
                                    </span>
                                </div>
                                <h3 class="mt-2 line-clamp-2 text-lg font-semibold text-slate-900">{{ $history->book->title }}</h3>
                                <p class="mt-1 text-sm text-slate-500">{{ $history->book->author }}</p>
                                    <p class="mt-4 text-xs font-medium text-blue-600">Terakhir dibuka {{ $history->read_at->diffForHumans() }}</p>
                                </div>
                            </div>
                        </a>
                    @endforeach
                </div>
            </section>
        @endif

        <section class="animate-[fadeIn_.85s_ease-out]">
            <div class="mb-4 flex items-center justify-between">
                <div>
                    <h2 class="text-2xl font-semibold text-slate-900">Buku Populer</h2>
                    <p class="text-sm text-slate-500">Paling banyak dibaca dan paling sering diunduh.</p>
                </div>
            </div>

            <div class="grid gap-4">
                @foreach ($popularBooks as $book)
                    <a href="{{ route('books.show', $book) }}" class="group flex flex-col gap-4 rounded-2xl border border-slate-200 bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md sm:flex-row sm:items-center">
                        <img src="{{ $book->cover_url ?? 'https://placehold.co/96x132/e2e8f0/475569?text=Book' }}" alt="{{ $book->title }}" class="h-32 w-24 rounded-xl object-cover">
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2">
                                <span class="rounded-full bg-blue-50 px-3 py-1 text-xs font-medium text-blue-600">{{ $book->category->name }}</span>
                                <span class="rounded-full bg-amber-50 px-3 py-1 text-xs font-medium text-amber-600">⭐ {{ number_format($book->average_rating, 1) }}</span>
                                <span class="rounded-full px-3 py-1 text-xs font-medium {{ $book->is_google_book ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                                    {{ $book->is_google_book ? 'Google Books' : 'Original' }}
                                </span>
                            </div>
                            <h3 class="mt-3 text-xl font-semibold text-slate-900">{{ $book->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $book->author }}</p>
                            <div class="mt-4 flex flex-wrap gap-4 text-sm text-slate-500">
                                <span>{{ $book->views }} pembaca</span>
                                <span>{{ $book->downloads }} download</span>
                                <span>{{ $book->bookmarks_count ?? 0 }} bookmark</span>
                                <span class="{{ $book->is_paid ? 'text-amber-600' : 'text-emerald-600' }}">{{ $book->formatted_price }}</span>
                            </div>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>

        <section class="animate-[fadeIn_1s_ease-out]">
            <div class="mb-5 flex items-center justify-between">
                <div>
                    <h2 id="katalog" class="text-2xl font-semibold text-slate-900">Katalog Buku</h2>
                    <p class="text-sm text-slate-500">{{ $books->total() }} buku tersedia di katalog.</p>
                </div>
            </div>

            <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                @forelse ($books as $book)
                    <article class="group overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm transition duration-300 hover:-translate-y-1 hover:shadow-md">
                        <a href="{{ route('books.show', $book) }}" class="block overflow-hidden">
                            <img
                                src="{{ $book->cover_url ?? 'https://placehold.co/640x420/e2e8f0/475569?text=Book+Cover' }}"
                                alt="{{ $book->title }}"
                                class="h-56 w-full object-cover transition duration-500 group-hover:scale-105"
                            >
                        </a>

                        <div class="p-5">
                            <div class="flex items-start justify-between gap-3">
                                <div class="flex flex-wrap gap-2">
                                    <span class="rounded-full bg-slate-100 px-3 py-1 text-xs font-medium uppercase tracking-[0.15em] text-slate-600">
                                        {{ $book->category->name }}
                                    </span>
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $book->is_google_book ? 'bg-emerald-50 text-emerald-600' : 'bg-violet-50 text-violet-600' }}">
                                        {{ $book->is_google_book ? 'Google Books' : 'Original' }}
                                    </span>
                                    <span class="rounded-full px-3 py-1 text-xs font-medium {{ $book->is_paid ? 'bg-amber-50 text-amber-700' : 'bg-emerald-50 text-emerald-700' }}">
                                        {{ $book->is_paid ? $book->formatted_price : 'Gratis' }}
                                    </span>
                                </div>
                                <div class="flex items-center gap-1 text-amber-500">
                                    @for ($star = 1; $star <= 5; $star++)
                                        <svg class="h-4 w-4 {{ $star <= round($book->average_rating) ? 'fill-current' : 'fill-slate-200 text-slate-200' }}" viewBox="0 0 20 20">
                                            <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 0 0 .95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 0 0-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 0 0-1.176 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 0 0-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81H7.03a1 1 0 0 0 .951-.69l1.07-3.292Z"/>
                                        </svg>
                                    @endfor
                                </div>
                            </div>

                            <h3 class="mt-4 line-clamp-2 text-xl font-semibold text-slate-900">{{ $book->title }}</h3>
                            <p class="mt-1 text-sm text-slate-500">{{ $book->author }}</p>
                            <p class="mt-3 line-clamp-3 text-sm leading-7 text-slate-600">{{ $book->description }}</p>

                            <div class="mt-5 flex items-center justify-between text-xs text-slate-500">
                                <span>{{ $book->views }} pembaca</span>
                                <span>{{ $book->downloads }} download</span>
                            </div>

                            <div class="mt-5 flex items-center gap-2">
                                <a href="{{ route('books.show', $book) }}" class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700">
                                    Detail
                                </a>

                                @auth
                                    <form method="POST" action="{{ route('books.bookmark', $book) }}">
                                        @csrf
                                        <button class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                            <svg class="h-4 w-4 {{ auth()->user()->hasBookmarked($book->id) ? 'fill-blue-600 text-blue-600' : 'text-slate-400' }}" viewBox="0 0 20 20">
                                                <path d="M5 3.75A1.75 1.75 0 0 1 6.75 2h6.5A1.75 1.75 0 0 1 15 3.75V18l-5-3.2L5 18V3.75Z"/>
                                            </svg>
                                            Bookmark
                                        </button>
                                    </form>
                                @else
                                    <a href="{{ route('login') }}" class="inline-flex items-center gap-2 rounded-lg border border-slate-300 px-3 py-2 text-sm font-medium text-slate-700 transition hover:bg-slate-50">
                                        <svg class="h-4 w-4 text-slate-400" viewBox="0 0 20 20">
                                            <path d="M5 3.75A1.75 1.75 0 0 1 6.75 2h6.5A1.75 1.75 0 0 1 15 3.75V18l-5-3.2L5 18V3.75Z"/>
                                        </svg>
                                        Bookmark
                                    </a>
                                @endauth
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="rounded-3xl border border-dashed border-slate-300 bg-white p-12 text-center sm:col-span-2 xl:col-span-3">
                        <div class="mx-auto flex h-24 w-24 items-center justify-center rounded-full bg-slate-100">
                            <svg class="h-10 w-10 text-slate-400" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 7.5A2.5 2.5 0 0 1 5.5 5H20M7 19h11.5A2.5 2.5 0 0 0 21 16.5v-10A2.5 2.5 0 0 0 18.5 4H7m0 15A2.5 2.5 0 0 1 4.5 16.5v-10A2.5 2.5 0 0 1 7 4h.5" />
                            </svg>
                        </div>
                        <h3 class="mt-6 text-2xl font-semibold text-slate-900">Buku tidak ditemukan</h3>
                        <p class="mt-3 text-sm leading-7 text-slate-500">
                            Coba ubah kata kunci pencarian, kategori, atau filter gratis dan berbayar untuk menemukan buku yang sesuai.
                        </p>
                        <a href="{{ route('books.index') }}" class="mt-6 inline-flex rounded-xl bg-blue-600 px-5 py-3 text-sm font-medium text-white transition hover:bg-blue-700">
                            Kembali ke katalog
                        </a>
                    </div>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $books->links() }}
            </div>
        </section>
    </div>

    <script>
        function searchBooks() {
            return {
                query: '',
                results: [],
                loading: false,
                open: false,
                init() {
                    document.addEventListener('click', (event) => {
                        if (! this.$el.contains(event.target)) {
                            this.open = false;
                        }
                    });
                },
                async fetchResults() {
                    if (this.query.trim().length < 2) {
                        this.results = [];
                        this.open = false;
                        return;
                    }

                    this.loading = true;
                    this.open = true;

                    try {
                        const response = await fetch(`{{ route('books.search-suggestions') }}?q=${encodeURIComponent(this.query)}`);
                        this.results = await response.json();
                    } catch (error) {
                        this.results = [];
                    } finally {
                        this.loading = false;
                    }
                }
            }
        }
    </script>
</x-app-layout>
