<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 md:flex-row md:items-end md:justify-between">
            <div>
                <p class="text-sm uppercase tracking-[0.35em] text-cyan-300">Admin Categories</p>
                <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-extrabold text-white">Kelola Kategori</h1>
            </div>
            <a href="{{ route('admin.books.index') }}" class="rounded-2xl border border-white/10 px-4 py-3 text-sm font-semibold text-white">Kembali ke Buku</a>
        </div>
    </x-slot>

    <div class="grid gap-6 lg:grid-cols-[0.9fr_1.1fr]">
        <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6">
            <h2 class="text-2xl font-bold text-white">{{ $editing ? 'Edit Kategori' : 'Tambah Kategori' }}</h2>
            <form method="POST" action="{{ $editing ? route('admin.categories.update', $currentCategory) : route('admin.categories.store') }}" class="mt-6 space-y-5">
                @csrf
                @if ($editing)
                    @method('PUT')
                @endif

                <div>
                    <label for="name" class="mb-2 block text-sm font-medium text-slate-300">Nama kategori</label>
                    <input id="name" name="name" value="{{ old('name', $currentCategory->name) }}" class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white focus:border-cyan-300 focus:outline-none" required>
                </div>

                <div>
                    <label for="description" class="mb-2 block text-sm font-medium text-slate-300">Deskripsi</label>
                    <textarea id="description" name="description" rows="5" class="w-full rounded-2xl border border-white/10 bg-slate-950/70 px-4 py-3 text-white focus:border-cyan-300 focus:outline-none">{{ old('description', $currentCategory->description) }}</textarea>
                </div>

                <div class="flex flex-wrap gap-3">
                    <button class="rounded-2xl bg-cyan-400 px-5 py-3 text-sm font-bold text-slate-950">{{ $editing ? 'Update Kategori' : 'Simpan Kategori' }}</button>
                    @if ($editing)
                        <a href="{{ route('admin.categories.index') }}" class="rounded-2xl border border-white/10 px-5 py-3 text-sm font-semibold text-white">Batal</a>
                    @endif
                </div>
            </form>
        </section>

        <section class="rounded-[2rem] border border-white/10 bg-slate-900/70 p-6">
            <h2 class="text-2xl font-bold text-white">Daftar Kategori</h2>
            <div class="mt-6 space-y-4">
                @forelse ($categories as $category)
                    <div class="rounded-[1.5rem] border border-white/8 bg-white/5 p-5">
                        <div class="flex flex-col gap-4 md:flex-row md:items-start md:justify-between">
                            <div>
                                <p class="font-semibold text-white">{{ $category->name }}</p>
                                <p class="mt-2 text-sm leading-7 text-slate-400">{{ $category->description ?: 'Belum ada deskripsi.' }}</p>
                                <p class="mt-3 text-xs uppercase tracking-[0.25em] text-cyan-300">{{ $category->books_count }} buku</p>
                            </div>
                            <div class="flex flex-wrap gap-3">
                                <a href="{{ route('admin.categories.edit', $category) }}" class="rounded-full border border-cyan-300/30 px-4 py-2 text-xs font-semibold text-cyan-300">Edit</a>
                                <form method="POST" action="{{ route('admin.categories.destroy', $category) }}" onsubmit="return confirm('Hapus kategori ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button class="rounded-full border border-rose-300/30 px-4 py-2 text-xs font-semibold text-rose-300">Hapus</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @empty
                    <p class="rounded-2xl border border-dashed border-white/10 p-6 text-sm text-slate-400">Belum ada kategori.</p>
                @endforelse
            </div>

            <div class="mt-6">
                {{ $categories->links() }}
            </div>
        </section>
    </div>
</x-app-layout>
