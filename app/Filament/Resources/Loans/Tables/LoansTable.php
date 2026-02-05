<?php

namespace App\Filament\Resources\Loans\Tables;

use App\Models\Loan;
use Filament\Tables\Table;
use Filament\Actions\Action;
use Filament\Actions\EditAction;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;

class LoansTable
{
    public static function configure(Table $table): Table
    {
        return $table
        ->columns([
            TextColumn::make('user.name')
                ->label('Peminjam')
                ->searchable(),
            
            TextColumn::make('book.title')
                ->label('Judul Buku')
                ->searchable(),

            TextColumn::make('borrow_date')
                ->label('Tgl Pinjam')
                ->date(),

            TextColumn::make('return_date')
                ->label('Tenggat Kembali')
                ->date()
                ->color(fn (Loan $record) => now() > $record->return_date && $record->status == 'borrowed' ? 'danger' : 'success'),

            TextColumn::make('status')
                ->badge()
                ->color(fn (string $state): string => match ($state) {
                    'borrowed' => 'warning', // Kuning (Sedang dipinjam)
                    'returned' => 'success', // Hijau (Sudah kembali)
                })
                ->formatStateUsing(fn (string $state): string => match ($state) {
                    'borrowed' => 'Dipinjam',
                    'returned' => 'Dikembalikan',
                }),
        ])
        ->filters([
            // Filter untuk melihat yang belum kembali saja
            SelectFilter::make('status')
                ->options([
                    'borrowed' => 'Sedang Dipinjam',
                    'returned' => 'Sudah Dikembalikan',
                ]),
        ])
        ->actions([
            // TOMBOL SAKTI: KEMBALIKAN BUKU
            Action::make('kembalikan')
                ->label('Proses Kembali')
                ->icon('heroicon-m-arrow-path')
                ->color('success')
                ->requiresConfirmation()
                ->modalHeading('Kembalikan Buku?')
                ->modalDescription('Stok buku akan bertambah otomatis +1.')
                ->visible(fn (Loan $record) => $record->status === 'borrowed') // Tombol hilang kalau sudah kembali
                ->action(function (Loan $record) {
                    // 1. Update status jadi returned
                    $record->update(['status' => 'returned']);
                    
                    // 2. Tambah stok buku +1
                    $record->book->increment('stock');
                }),
        ])
        ->defaultSort('created_at', 'desc');
    }
}
