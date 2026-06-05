@php
    $isEdit = $book->exists;
@endphp

<input id="source" type="hidden" name="source" value="{{ old('source', $book->source ?? 'local') }}">
<input id="google_books_id" type="hidden" name="google_books_id" value="{{ old('google_books_id', $book->google_books_id) }}">
<input id="google_preview_link" type="hidden" name="google_preview_link" value="{{ old('google_preview_link', $book->google_preview_link) }}">
<input id="google_info_link" type="hidden" name="google_info_link" value="{{ old('google_info_link', $book->google_info_link) }}">
<input id="google_thumbnail" type="hidden" name="google_thumbnail" value="{{ old('google_thumbnail', $book->google_thumbnail) }}">

<div class="grid gap-6 lg:grid-cols-[1.1fr_0.9fr]">
    <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="title" class="mb-2 block text-sm font-medium text-slate-700">Judul Buku</label>
            <input id="title" name="title" value="{{ old('title', $book->title) }}" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none" required>
            @error('title')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="author" class="mb-2 block text-sm font-medium text-slate-700">Penulis</label>
            <input id="author" name="author" value="{{ old('author', $book->author) }}" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none" required>
            @error('author')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="description" class="mb-2 block text-sm font-medium text-slate-700">Deskripsi</label>
            <textarea id="description" name="description" rows="8" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none" required>{{ old('description', $book->description) }}</textarea>
            @error('description')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>
    </div>

    <div class="space-y-5 rounded-2xl border border-slate-200 bg-white p-6 shadow-sm">
        <div>
            <label for="category_id" class="mb-2 block text-sm font-medium text-slate-700">Kategori</label>
            <select id="category_id" name="category_id" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none" required>
                <option value="">Pilih kategori</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected(old('category_id', $book->category_id) == $category->id)>{{ $category->name }}</option>
                @endforeach
            </select>
            @error('category_id')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="grid gap-5 md:grid-cols-2">
            <div>
                <label for="access_type" class="mb-2 block text-sm font-medium text-slate-700">Tipe Akses</label>
                <select id="access_type" name="access_type" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none" required>
                    <option value="free" @selected(old('access_type', $book->access_type ?? 'free') === 'free')>Gratis</option>
                    <option value="paid" @selected(old('access_type', $book->access_type ?? 'free') === 'paid')>Berbayar</option>
                </select>
                @error('access_type')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
            <div>
                <label for="price" class="mb-2 block text-sm font-medium text-slate-700">Harga</label>
                <input id="price" type="number" min="0" name="price" value="{{ old('price', $book->price ?? 0) }}" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-slate-900 focus:border-blue-500 focus:outline-none">
                <p class="mt-2 text-xs text-slate-500">Isi `0` untuk buku gratis. Contoh `25000` untuk Rp 25.000.</p>
                @error('price')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
            </div>
        </div>

        <div>
            <label for="cover" class="mb-2 block text-sm font-medium text-slate-700">Cover Buku</label>
            <input id="cover" type="file" name="cover" accept="image/*" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-600">
            @if ($isEdit && $book->cover_url)
                <img src="{{ $book->cover_url }}" alt="{{ $book->title }}" class="mt-4 h-40 rounded-2xl object-cover">
            @endif
            <p class="mt-2 text-xs text-slate-500">Kosongkan jika memakai cover resmi dari Google Books.</p>
            @error('cover')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div>
            <label for="pdf_file" class="mb-2 block text-sm font-medium text-slate-700">File PDF</label>
            <input id="pdf_file" type="file" name="pdf_file" accept="application/pdf" class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm text-slate-600" {{ $isEdit ? '' : 'required' }}>
            <p class="mt-2 text-xs text-slate-500">PDF wajib untuk buku lokal. Jika buku berasal dari Google Books, preview resmi Google akan dipakai.</p>
            @error('pdf_file')<p class="mt-2 text-sm text-rose-600">{{ $message }}</p>@enderror
        </div>

        <div class="flex flex-wrap gap-3 pt-4">
            <button class="rounded-lg bg-blue-600 px-5 py-3 text-sm font-medium text-white">{{ $isEdit ? 'Update Buku' : 'Simpan Buku' }}</button>
            <a href="{{ route('admin.books.index') }}" class="rounded-lg border border-slate-300 px-5 py-3 text-sm font-medium text-slate-700">Batal</a>
        </div>
    </div>
</div>
