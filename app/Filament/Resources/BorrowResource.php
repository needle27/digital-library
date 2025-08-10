<?php

namespace App\Filament\Resources;

use App\Filament\Resources\BorrowResource\Pages;
use App\Models\Borrow;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Carbon;

class BorrowResource extends Resource
{
    protected static ?string $model = Borrow::class;
    protected static ?string $navigationIcon = 'heroicon-o-calendar-days';
    protected static ?string $navigationGroup = 'Library Transactions';

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->relationship('user', 'name')
                    ->label('Member')
                    ->required(),

                Forms\Components\Select::make('book_id')
                    ->relationship('book', 'title')
                    ->label('Book')
                    ->required(),

                Forms\Components\DatePicker::make('borrow_date')
                    ->label('Borrow Date')
                    ->default(Carbon::now())
                    ->reactive()
                    ->afterStateUpdated(fn($state, callable $set) =>
                        $set('return_date', Carbon::parse($state)->addDays(14))
                    )
                    ->required(),

                Forms\Components\DatePicker::make('return_date')
                    ->label('Return Date')
                    ->default(fn ($get) => \Carbon\Carbon::parse($get('borrow_date'))->addDays(14))
                    ->readOnly()
                    ->required(),

                Forms\Components\Select::make('status')
                    ->options([
                        'borrowed' => 'Borrowed',
                        'returned' => 'Returned',
                        'late' => 'Late',
                    ])
                    ->default('borrowed')
                    ->required(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Member')
                    ->searchable(),

                Tables\Columns\TextColumn::make('book.title')
                    ->label('Book')
                    ->searchable(),

                Tables\Columns\TextColumn::make('borrow_date')
                    ->label('Borrow Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('return_date')
                    ->label('Return Date')
                    ->date()
                    ->sortable(),

                Tables\Columns\TextColumn::make('status')
                    ->colors([
                        'warning' => 'borrowed',
                        'success' => 'returned',
                        'danger' => 'late',
                    ]),
            ])
            ->defaultSort('borrow_date', 'desc')
            ->filters([
                Tables\Filters\SelectFilter::make('status')
                    ->options([
                        'borrowed' => 'Borrowed',
                        'returned' => 'Returned',
                        'late' => 'Late',
                    ]),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\DeleteBulkAction::make(),
            ]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListBorrows::route('/'),
            'create' => Pages\CreateBorrow::route('/create'),
            'edit' => Pages\EditBorrow::route('/{record}/edit'),
        ];
    }
}
