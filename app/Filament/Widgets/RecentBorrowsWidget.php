<?php
namespace App\Filament\Widgets;

use App\Models\Borrow;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class RecentBorrowsWidget extends BaseWidget
{
    public function table(Table $table): Table
    {
        return $table
            ->query(
                Borrow::with(['book', 'user'])  // Mengambil data peminjaman dengan relasi buku dan pengguna
                    ->latest()  // Mengurutkan berdasarkan tanggal peminjaman terbaru
                    ->limit(10)  // Menampilkan 10 peminjaman terbaru
            )
            ->columns([
                TextColumn::make('book.title')  // Menampilkan judul buku
                    ->label('Book Title')
                    ->sortable()
                    ->searchable(),  // Menambahkan kemampuan pencarian
                TextColumn::make('user.name')  // Menampilkan nama pengguna
                    ->label('User')
                    ->sortable()
                    ->searchable(),  // Menambahkan kemampuan pencarian
                TextColumn::make('borrow_date')  // Menampilkan tanggal peminjaman
                    ->label('Borrow Date')
                    ->sortable()
                    ->date(),  // Memformat tanggal
                TextColumn::make('return_date')  // Menampilkan tanggal pengembalian
                    ->label('Return Date')
                    ->sortable()
                    ->date(),  // Memformat tanggal
            ])
            ->filters([  // Menambahkan filter untuk status peminjaman
                SelectFilter::make('status')
                    ->options([
                        'borrowed' => 'Borrowed',
                        'returned' => 'Returned',
                    ])
                    ->label('Status')
            ]);
    }
}
