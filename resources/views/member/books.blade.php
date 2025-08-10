@extends('member.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Katalog Buku</h1>

    <form method="GET" class="flex gap-2 mb-4" id="filter-form">
        <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari buku..."
            class="border p-2 rounded w-full" id="search-input">
        <select name="category" class="border p-2 rounded" id="category-select">
            <option value="">Semua Kategori</option>
            @foreach($categories as $cat)
                <option value="{{ $cat->id }}" {{ request('category') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
            @endforeach
        </select>
        <button type="submit" class="bg-blue-500 text-white px-4 rounded">Cari</button>
    </form>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
        @foreach($books as $book)
            <div class="bg-indigo shadow rounded p-2 book-item" data-category="{{ $book->category_id }}">
                <img src="{{ $book->cover }}" alt="Cover" class="w-full h-40 object-cover mb-2">
                <h2 class="font-bold">{{ $book->title }}</h2>
                <p class="text-sm text-gray-600">{{ $book->author }}</p>
                <a href="{{ route('member.book.detail', $book->id) }}" class="text-blue-500 text-sm">Detail</a>
            </div>
        @endforeach
    </div>
@endsection