<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.25em] text-slate-500">Dashboard</p>
                <h2 class="font-['Plus_Jakarta_Sans'] text-3xl font-semibold text-slate-900">
                    {{ $mode === 'admin' ? 'Panel Admin PustakaKu' : 'Ruang Baca Saya' }}
                </h2>
            </div>
            <p class="max-w-2xl text-sm text-slate-600">
                {{ $mode === 'admin' ? 'Kelola buku, kategori, dan aktivitas katalog dari satu tempat.' : 'Lanjutkan membaca, cek bookmark, dan temukan bacaan baru yang cocok untuk Anda.' }}
            </p>
        </div>
    </x-slot>

    <div class="space-y-8">
        <section class="grid gap-4 md:grid-cols-2 xl:grid-cols-4">
            @foreach ($stats as $label => $value)
                <div class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
                    <p class="text-sm uppercase tracking-[0.15em] text-slate-500">{{ str($label)->headline() }}</p>
                    <p class="mt-4 font-['Plus_Jakarta_Sans'] text-4xl font-semibold text-slate-900">{{ $value }}</p>
                </div>
            @endforeach
        </section>

        @if ($mode === 'admin')
            <section class="grid gap-6 lg:grid-cols-[1.3fr_0.7fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Buku Terbaru</h3>
                            <p class="text-sm text-slate-500">Pantau katalog yang baru diupload.</p>
                        </div>
                        <a href="{{ route('admin.books.index') }}" class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white">Kelola Buku</a>
                    </div>

                    <div class="mt-6 space-y-4">
                        @forelse ($recentBooks as $book)
                            <div class="flex flex-col gap-3 rounded-xl border border-slate-200 bg-slate-50 p-4 md:flex-row md:items-center md:justify-between">
                                <div>
                                    <p class="font-semibold text-slate-900">{{ $book->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $book->author }} • {{ $book->category->name }}</p>
                                </div>
                                <div class="text-sm text-slate-600">
                                    <span>{{ $book->views }} views</span>
                                    <span class="mx-2 text-slate-400">•</span>
                                    <span>{{ $book->downloads }} downloads</span>
                                </div>
                            </div>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Belum ada buku di katalog.</p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-semibold text-slate-900">Aksi Cepat</h3>
                        <div class="mt-4 grid gap-3">
                            <a href="{{ route('admin.books.create') }}" class="rounded-lg bg-blue-600 px-4 py-3 text-center font-medium text-white">Tambah Buku</a>
                            <a href="{{ route('admin.categories.index') }}" class="rounded-lg border border-slate-300 px-4 py-3 text-center font-medium text-slate-700">Kelola Kategori</a>
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-semibold text-slate-900">User Terbaru</h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($latestUsers as $user)
                                <div class="rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="font-semibold text-slate-900">{{ $user->name }}</p>
                                    <p class="text-sm text-slate-500">{{ $user->email }}</p>
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @else
            <section class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
                <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-xl font-semibold text-slate-900">Bookmark Saya</h3>
                            <p class="text-sm text-slate-500">Buku favorit yang ingin Anda baca lagi.</p>
                        </div>
                        <a href="{{ route('books.index') }}" class="text-sm font-medium text-blue-600">Cari buku</a>
                    </div>

                    <div class="mt-6 grid gap-4 md:grid-cols-2">
                        @forelse ($bookmarks as $book)
                            <a href="{{ route('books.show', $book) }}" class="rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:bg-slate-100">
                                <p class="font-semibold text-slate-900">{{ $book->title }}</p>
                                <p class="mt-1 text-sm text-slate-500">{{ $book->author }}</p>
                                <p class="mt-3 inline-flex rounded-full bg-blue-50 px-3 py-1 text-xs text-blue-600">{{ $book->category->name }}</p>
                            </a>
                        @empty
                            <p class="rounded-xl border border-dashed border-slate-300 p-6 text-sm text-slate-500 md:col-span-2">Belum ada bookmark. Tambahkan dari halaman detail buku.</p>
                        @endforelse
                    </div>
                </div>

                <div class="space-y-6">
                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-semibold text-slate-900">Riwayat Baca</h3>
                        <div class="mt-4 space-y-3">
                            @forelse ($histories as $history)
                                <a href="{{ route('books.read', $history->book) }}" class="block rounded-xl border border-slate-200 bg-slate-50 p-4 transition hover:bg-slate-100">
                                    <p class="font-semibold text-slate-900">{{ $history->book->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $history->read_at->diffForHumans() }}</p>
                                </a>
                            @empty
                                <p class="rounded-xl border border-dashed border-slate-300 p-6 text-sm text-slate-500">Riwayat baca masih kosong.</p>
                            @endforelse
                        </div>
                    </div>

                    <div class="rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
                        <h3 class="text-xl font-semibold text-slate-900">Rekomendasi Cepat</h3>
                        <div class="mt-4 space-y-3">
                            @foreach ($recommendedBooks as $book)
                                <a href="{{ route('books.show', $book) }}" class="block rounded-xl border border-slate-200 bg-slate-50 p-4">
                                    <p class="font-semibold text-slate-900">{{ $book->title }}</p>
                                    <p class="text-sm text-slate-500">{{ $book->author }}</p>
                                </a>
                            @endforeach
                        </div>
                    </div>
                </div>
            </section>
        @endif
    </div>
</x-app-layout>
