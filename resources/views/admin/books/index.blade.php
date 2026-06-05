<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-4 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.2em] text-slate-500">Admin Books</p>
                <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-semibold text-slate-900">Kelola Buku</h1>
            </div>
            <a href="{{ route('admin.books.create') }}" class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">Tambah Buku</a>
        </div>
    </x-slot>

    <div class="space-y-6">
        <form method="GET" class="rounded-2xl border border-slate-200 bg-white p-5 shadow-sm">
            <div class="flex flex-col gap-4 md:flex-row">
                <input name="search" value="{{ $search }}" placeholder="Cari judul atau penulis..." class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none">
                <button class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">Cari</button>
            </div>
        </form>

        <div class="overflow-hidden rounded-2xl border border-slate-200 bg-white shadow-sm">
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200 text-sm text-slate-700">
                    <thead class="bg-slate-50 text-left text-xs uppercase tracking-[0.15em] text-slate-500">
                        <tr>
                            <th class="px-6 py-4">Judul</th>
                            <th class="px-6 py-4">Kategori</th>
                            <th class="px-6 py-4">Statistik</th>
                            <th class="px-6 py-4">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200">
                        @forelse ($books as $book)
                            <tr>
                                <td class="px-6 py-4">
                                    <p class="font-semibold text-slate-900">{{ $book->title }}</p>
                                    <p class="text-xs text-slate-500">{{ $book->author }}</p>
                                </td>
                                <td class="px-6 py-4">{{ $book->category->name }}</td>
                                <td class="px-6 py-4">{{ $book->views }} views / {{ $book->downloads }} downloads</td>
                                <td class="px-6 py-4">
                                    <div class="flex flex-wrap gap-3">
                                        <a href="{{ route('admin.books.edit', $book) }}" class="rounded-lg border border-slate-300 px-4 py-2 text-xs font-medium text-slate-700">Edit</a>
                                        <form method="POST" action="{{ route('admin.books.destroy', $book) }}" onsubmit="return confirm('Hapus buku ini?')">
                                            @csrf
                                            @method('DELETE')
                                            <button class="rounded-lg border border-rose-300 px-4 py-2 text-xs font-medium text-rose-600">Hapus</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="px-6 py-10 text-center text-slate-500">Belum ada data buku.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        {{ $books->links() }}
    </div>
</x-app-layout>
