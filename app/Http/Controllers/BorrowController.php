<?php

namespace App\Http\Controllers;

use App\Models\Borrow;
use App\Models\Book;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BorrowController extends Controller
{
    // Pinjam Buku
    public function store($id)
    {
        $book = Book::findOrFail($id);

        if ($book->stock <= 0) {
            return back()->with('error', 'Stok buku habis.');
        }

        Borrow::create([
            'user_id' => Auth::id(), // ✅ Ganti auth()->id()
            'book_id' => $book->id,
            'borrow_date' => now(),
            'return_date' => now()->addDays(14),
            'status' => 'borrowed'
        ]);

        $book->decrement('stock');

        return back()->with('success', 'Peminjaman berhasil.');
    }

    // Riwayat Peminjaman
    public function myBorrows()
    {
        $borrows = Borrow::with('book')
             ->where('user_id', Auth::id()) // ✅ Ganti auth()->id()
            ->get();
        return view('borrows.index', compact('borrows'));
    }
}
