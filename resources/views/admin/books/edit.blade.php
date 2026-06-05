<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-sm uppercase tracking-[0.35em] text-cyan-300">Admin Books</p>
            <h1 class="font-['Plus_Jakarta_Sans'] text-3xl font-extrabold text-white">Edit Buku</h1>
        </div>
    </x-slot>

    <form method="POST" action="{{ route('admin.books.update', $book) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        @include('admin.books._form')
    </form>
</x-app-layout>
