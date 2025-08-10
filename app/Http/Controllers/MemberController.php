<?php
namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class MemberController extends Controller
{
   public function home() {
    $popularBooks = Book::withCount('borrows')
        ->orderByDesc('borrows_count')
        ->take(6)
        ->get();

    $recentBooks = Book::latest()->take(6)->get();

    return view('member.home', [
        'booksCount' => Book::count(),
        'categoriesCount' => Category::count(),
        'activeBorrows' => Borrow::where('status', 'borrowed')->count(),
        'popularBooks' => $popularBooks,
        'recentBooks' => $recentBooks,
    ]);
}


    public function books(Request $request) {
        $query = Book::query();
        if ($request->search) {
            $query->where('title', 'like', "%{$request->search}%");
        }
        if ($request->category) {
            $query->where('category_id', $request->category);
        }
        return view('member.books', [
            'books' => $query->get(),
            'categories' => Category::all(),
        ]);
    }

    public function bookDetail($id) {
        return view('member.book-detail', [
            'book' => Book::findOrFail($id)
        ]);
    }

    public function borrow($id) {
        $book = Book::findOrFail($id);
        if ($book->stock > 0) {
            Borrow::create([
                'user_id' => Auth::id(), // ✅ Gunakan Auth facade
                'book_id' => $book->id,
                'borrow_date' => now(),
                'return_date' => now()->addDays(14),
                'status' => 'borrowed'
            ]);
            $book->decrement('stock');
        }
        return redirect()->route('member.borrows');
    }

    public function borrows() {
        return view('member.borrows', [
            'borrows' => Borrow::where('user_id', Auth::id()) // ✅ Gunakan Auth facade
                ->with('book')
                ->get()
        ]);
    }
}
