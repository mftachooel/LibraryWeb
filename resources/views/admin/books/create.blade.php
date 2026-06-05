<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Admin Books</p>
            <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-semibold text-slate-900">Tambah Buku Baru</h1>
        </div>
    </x-slot>

    <div x-data="googleBooksImport()" class="mb-6 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <h2 class="text-xl font-semibold text-slate-900">Import dari Google Books</h2>
                <p class="text-sm text-slate-500">Cari metadata, cover, dan preview resmi Google Books lalu isi form otomatis.</p>
            </div>
        </div>

        <div class="mt-4 flex flex-col gap-3 md:flex-row">
            <input x-model="query" @keydown.enter.prevent="search()" type="text" placeholder="Contoh: Atomic Habits, Clean Code, Harry Potter" class="w-full rounded-lg border border-slate-300 px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none">
            <button @click="search()" type="button" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">Cari Google Books</button>
        </div>

        <p x-show="loading" class="mt-3 text-sm text-slate-500" style="display: none;">Mengambil data dari Google Books...</p>
        <p x-show="error" x-text="error" class="mt-3 text-sm text-rose-600" style="display: none;"></p>

        <div class="mt-4 grid gap-4 md:grid-cols-2 xl:grid-cols-3">
            <template x-for="item in results" :key="item.id">
                <div class="rounded-xl border border-slate-200 p-4">
                    <div class="flex gap-3">
                        <img :src="item.thumbnail || 'https://placehold.co/80x110/e2e8f0/475569?text=Book'" alt="" class="h-28 w-20 rounded-lg object-cover">
                        <div class="min-w-0">
                            <p class="line-clamp-2 font-semibold text-slate-900" x-text="item.title"></p>
                            <p class="mt-1 text-sm text-slate-500" x-text="item.author"></p>
                            <p class="mt-1 text-xs text-blue-600" x-text="item.categories?.join(', ') || 'Kategori tidak tersedia'"></p>
                            <p class="mt-1 text-xs text-slate-400" x-text="item.published_date || ''"></p>
                        </div>
                    </div>
                    <button @click="fillForm(item)" type="button" class="mt-4 w-full rounded-lg border border-slate-300 px-4 py-2 text-sm font-medium text-slate-700 hover:bg-slate-50">
                        Gunakan Buku Ini
                    </button>
                </div>
            </template>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.books.store') }}" enctype="multipart/form-data">
        @csrf
        @include('admin.books._form')
    </form>

    <script>
        function googleBooksImport() {
            return {
                query: '',
                loading: false,
                results: [],
                error: '',
                async search() {
                    if (this.query.trim().length < 2) return;
                    this.loading = true;
                    this.results = [];
                    this.error = '';

                    try {
                        const response = await fetch(`{{ route('admin.google-books.search') }}?q=${encodeURIComponent(this.query)}`);
                        const payload = await response.json();

                        if (!response.ok) {
                            this.error = payload.message || 'Google Books tidak bisa diakses saat ini.';
                            return;
                        }

                        this.results = payload;
                    } catch (error) {
                        this.error = 'Terjadi masalah saat menghubungi Google Books.';
                    } finally {
                        this.loading = false;
                    }
                },
                fillForm(item) {
                    document.getElementById('title').value = item.title || '';
                    document.getElementById('author').value = item.author || '';
                    document.getElementById('description').value = item.description || '';
                    document.getElementById('source').value = 'google_books';
                    document.getElementById('google_books_id').value = item.id || '';
                    document.getElementById('google_preview_link').value = item.preview_link || '';
                    document.getElementById('google_info_link').value = item.info_link || '';
                    document.getElementById('google_thumbnail').value = item.thumbnail || '';
                }
            }
        }
    </script>
</x-app-layout>
