<?php

namespace Database\Seeders;

use App\Models\Book;
use App\Models\User;
use App\Models\Borrow;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class BorrowSeeder extends Seeder
{
    public function run()
    {
        // Ambil beberapa buku dan pengguna sebagai dummy
        $books = Book::all();
        $users = User::all();

        // peminjaman dari Januari 2025 sampai Agustus 8, 2025
        $startDate = Carbon::create(2025, 1, 1);  // Mulai dari Januari 1, 2025
        $endDate = Carbon::create(2025, 8, 8);   // Hingga Agustus 8, 2025

        // Membuat 10 peminjaman terlambat
        foreach ($books->take(10) as $book) {
            $borrowDate = $startDate->copy()->addDays(rand(0, 200));  // Rentang peminjaman acak
            $returnDate = $borrowDate->copy()->addDays(14);  // Peminjaman dengan 14 hari pengembalian
            $overdueReturnDate = $returnDate->copy()->addDays(rand(1, 30)); // Peminjaman terlambat

            Borrow::create([
                'user_id' => $users->random()->id,  // Pilih pengguna secara acak
                'book_id' => $book->id,             // Pilih buku secara acak
                'borrow_date' => $borrowDate,       // Tanggal peminjaman acak
                'return_date' => $overdueReturnDate,  // Tanggal pengembalian terlambat
                'status' => 'borrowed',             // Status "borrowed"
            ]);
        }

        // Membuat 10 peminjaman yang tidak terlambat
        foreach ($books->skip(10)->take(10) as $book) {
            $borrowDate = $startDate->copy()->addDays(rand(0, 200));  // Rentang peminjaman acak
            $returnDate = $borrowDate->copy()->addDays(14);  // Tanggal pengembalian sesuai

            Borrow::create([
                'user_id' => $users->random()->id,  // Pilih pengguna secara acak
                'book_id' => $book->id,             // Pilih buku secara acak
                'borrow_date' => $borrowDate,       // Tanggal peminjaman acak
                'return_date' => $returnDate,       // Tanggal pengembalian tidak terlambat
                'status' => 'borrowed',             // Status "borrowed"
            ]);
        }
    }
}
