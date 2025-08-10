@extends('member.layout')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Dashboard</h1>

    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
        <div class="bg-white dark:bg-white/10 backdrop-blur p-4 shadow rounded-lg">
            <p class="text-gray-700 dark:text-white">Jumlah Buku</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $booksCount }}</p>
        </div>
        <div class="bg-white dark:bg-white/10 backdrop-blur p-4 shadow rounded-lg">
            <p class="text-gray-700 dark:text-white">Kategori</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $categoriesCount }}</p>
        </div>
        <div class="bg-white dark:bg-white/10 backdrop-blur p-4 shadow rounded-lg">
            <p class="text-gray-700 dark:text-white">Peminjaman Aktif</p>
            <p class="text-xl font-bold text-gray-900 dark:text-white">{{ $activeBorrows }}</p>
        </div>
    </div>

    <div class="mb-8">
        <h2 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">📕 Buku Terbaru</h2>
        <div class="flex space-x-4 overflow-x-auto pb-2">
            @foreach ($recentBooks as $book)
                <div class="min-w-[200px] bg-white dark:bg-white/10 backdrop-blur rounded p-4 shadow-lg">
                    <p class="font-bold text-gray-900 dark:text-white">{{ $book->title }}</p>
                    <p class="text-sm text-gray-800 dark:text-white">{{ $book->author }}</p>
                    <a href="{{ route('member.book.detail', $book->id) }}" class="text-blue-500 hover:underline text-sm">Lihat
                        Detail</a>
                </div>
            @endforeach
        </div>
    </div>

    <div>
        <h2 class="text-xl font-semibold mb-2 text-gray-900 dark:text-white">🌟 Buku Paling Sering Dipinjam</h2>
        <div class="flex space-x-4 overflow-x-auto pb-2">
            @foreach ($popularBooks as $book)
                <div class="min-w-[200px] bg-white dark:bg-white/10 backdrop-blur rounded p-4 shadow-lg">
                    <p class="font-bold text-gray-900 dark:text-white">{{ $book->title }}</p>
                    <p class="text-sm text-gray-800 dark:text-white">{{ $book->author }}</p>
                    <p class="text-sm text-green-600 dark:text-green-400">Total dipinjam: {{ $book->borrows_count }}</p>
                    <a href="{{ route('member.book.detail', $book->id) }}" class="text-blue-500 hover:underline text-sm">Lihat
                        Detail</a>
                </div>
            @endforeach
        </div>
    </div>
@endsection