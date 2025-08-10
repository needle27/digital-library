<?php
namespace App\Filament\Widgets;

use App\Models\Borrow;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;

class OverdueBorrowsWidget extends BaseWidget
{
    // Tentukan tampilan widget

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                Borrow::with(['book', 'user'])  // Mengambil data peminjaman dengan relasi buku dan pengguna
                    ->where('status', 'borrowed')
                    ->where('return_date', '<', now()) // Peminjaman yang terlambat
                    ->latest()  // Mengurutkan berdasarkan tanggal terbaru
            )
            ->columns([
                TextColumn::make('book.title')  // Menampilkan judul buku
                    ->label('Book Title')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('user.name')  // Menampilkan nama pengguna
                    ->label('User')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('borrow_date')  // Menampilkan tanggal peminjaman
                    ->label('Borrow Date')
                    ->sortable()
                    ->date(),  // Memformat tanggal
                TextColumn::make('return_date')  // Menampilkan tanggal pengembalian
                    ->label('Return Date')
                    ->sortable()
                    ->date(),  // Memformat tanggal
            ]);
    }
}
