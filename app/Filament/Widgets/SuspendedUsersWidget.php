<?php
namespace App\Filament\Widgets;

use App\Models\User;
use Filament\Tables;
use Filament\Widgets\TableWidget as BaseWidget;
use Filament\Tables\Columns\TextColumn; // Gunakan TextColumn

class SuspendedUsersWidget extends BaseWidget
{

    public function table(Tables\Table $table): Tables\Table
    {
        return $table
            ->query(
                User::where('status', 'suspended')  // Mengambil data pengguna dengan status suspended
            )
            ->columns([
                TextColumn::make('name')  // Menampilkan nama pengguna
                    ->label('User Name')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('email')  // Menampilkan email pengguna
                    ->label('Email')
                    ->sortable()
                    ->searchable(),
                TextColumn::make('status')  // Menampilkan status pengguna
                    ->label('Status')
                    ->sortable(),
            ]);
    }
}
