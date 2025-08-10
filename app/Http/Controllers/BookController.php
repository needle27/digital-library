<?php

namespace App\Http\Controllers;

use App\Models\Book;
use Illuminate\Http\Request;

class BookController extends Controller
{
    // Katalog Buku
    public function index(Request $request)
    {
        $books = Book::with('category')
            ->when($request->search, fn($q) => $q->where('title', 'like', "%$request->search%"))
            ->when($request->category, fn($q) => $q->where('category_id', $request->category))
            ->paginate(12);

        return view('books.index', compact('books'));
    }

    // Detail Buku
    public function show($id)
    {
        $book = Book::with('category')->findOrFail($id);
        return view('books.show', compact('book'));
    }
}
