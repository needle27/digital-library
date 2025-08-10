<?php

namespace App\Filament\Widgets;

use App\Models\Borrow;
use Filament\Widgets\ChartWidget;
use Filament\Charts\BarChart;

class RecentActivityWidget extends ChartWidget
{
    protected static ?string $heading = 'Aktivitas Terbaru';

    // Mendapatkan data untuk grafik
    protected function getData(): array
    {
        $borrowsPerMonth = Borrow::selectRaw('count(*) as borrow_count, MONTH(borrow_date) as month')
            ->groupBy('month')
            ->orderBy('month')
            ->limit(6)
            ->get();

        // Data bulan dan peminjaman
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'May', 'Jun'];
        $borrowCounts = [0, 0, 0, 0, 0, 0];

        foreach ($borrowsPerMonth as $index => $borrow) {
            $borrowCounts[$index] = $borrow->borrow_count;
        }

        return [
            'labels' => $months, // Menampilkan label bulan
            'datasets' => [
                [
                    'label' => 'Jumlah Peminjaman',
                    'data' => $borrowCounts, // Data jumlah peminjaman per bulan
                    'backgroundColor' => '#6366F1', // Warna grafik
                    'borderColor' => '#4F46E5', // Warna border grafik
                ],
            ],
        ];
    }

    // Menentukan tipe grafik (Bar Chart)
    protected function getType(): string
    {
        return 'bar'; // Menampilkan grafik jenis Bar
    }
}
