@extends('member.layout')

@section('content')
    <div class="flex gap-4">
        <img src="{{ $book->cover }}" alt="Cover" class="w-48 h-64 object-cover shadow rounded">
        <div>
            <h1 class="text-3xl font-bold mb-2">{{ $book->title }}</h1>
            <p class="text-gray-100">Penulis: {{ $book->author }}</p>
            <p class="text-gray-100">Tahun: {{ $book->year }}</p>
            <p class="text-gray-100">Stok: {{ $book->stock }}</p>

            @if($book->stock > 0)
                <form action="{{ route('member.borrow', $book->id) }}" method="POST" class="mt-4">
                    @csrf
                    <button type="submit" class="bg-green-500 text-white px-4 py-2 rounded">Pinjam Buku</button>
                </form>
            @else
                <p class="text-red-500 mt-4">Stok Habis</p>
            @endif
        </div>
    </div>
@endsection