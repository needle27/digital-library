<?php
namespace App\Filament\Widgets;

use App\Models\Book;
use App\Models\Borrow;
use App\Models\Category;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget\Card;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;

class BookStatsWidget extends BaseWidget
{
    protected function getCards(): array
    {
        return [
            Card::make('Jumlah Buku', Book::count())
                ->description('Total jumlah buku yang tersedia'),

            Card::make('Jumlah Peminjaman', Borrow::count())
                ->description('Total peminjaman yang sedang berjalan'),

            Card::make('Jumlah Kategori Buku', Category::count())
                ->description('Total kategori buku yang tersedia'),

            Card::make('Pengguna Aktif', User::where('status', 'active')->count())
                ->description('Pengguna yang aktif dalam sistem'),
        ];
    }
}
