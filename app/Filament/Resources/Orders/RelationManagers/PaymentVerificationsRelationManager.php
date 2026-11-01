<?php

namespace App\Filament\Resources\Orders\RelationManagers;

use Filament\Actions\ViewAction;
use Filament\Infolists\Components\TextEntry;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class PaymentVerificationsRelationManager extends RelationManager
{
    protected static string $relationship = 'paymentVerifications';

    protected static ?string $title = 'Riwayat Verifikasi Pembayaran';

    public function form(Schema $schema): Schema
    {
        return $schema->components([]);
    }

    public function infolist(Schema $schema): Schema
    {
        return $schema->components([
            TextEntry::make('outcome')
                ->label('Hasil Verifikasi')
                ->formatStateUsing(fn (?string $state): string => match ($state) {
                    'verified' => 'Terverifikasi',
                    'rejected' => 'Ditolak',
                    default => $state ?? '-',
                }),

            TextEntry::make('amount')
                ->label('Nominal Pesanan')
                ->money('IDR', locale: 'id'),

            TextEntry::make('transaction_reference')
                ->label('Referensi Transaksi')
                ->placeholder('-'),

            TextEntry::make('notes')
                ->label('Catatan Pemeriksaan')
                ->placeholder('-'),

            TextEntry::make('admin.name')
                ->label('Admin Pemeriksa')
                ->placeholder('-'),

            TextEntry::make('verified_at')
                ->label('Waktu Verifikasi')
                ->dateTime('d M Y, H:i:s'),
        ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('outcome')
            ->columns([
                TextColumn::make('outcome')
                    ->label('Hasil')
                    ->badge()
                    ->formatStateUsing(fn (?string $state): string => match ($state) {
                        'verified' => 'Terverifikasi',
                        'rejected' => 'Ditolak',
                        default => $state ?? '-',
                    })
                    ->color(fn (?string $state): string => match ($state) {
                        'verified' => 'success',
                        'rejected' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),

                TextColumn::make('amount')
                    ->label('Nominal Pesanan')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('transaction_reference')
                    ->label('Referensi Transaksi')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('admin.name')
                    ->label('Admin Pemeriksa')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('verified_at')
                    ->label('Waktu Verifikasi')
                    ->dateTime('d M Y, H:i')
                    ->sortable(),

                TextColumn::make('notes')
                    ->label('Catatan')
                    ->limit(50)
                    ->tooltip(fn ($record): ?string => $record->notes),
            ])
            ->defaultSort('verified_at', 'desc')
            ->recordActions([
                ViewAction::make()
                    ->label('Detail'),
            ])
            ->toolbarActions([]);
    }
}