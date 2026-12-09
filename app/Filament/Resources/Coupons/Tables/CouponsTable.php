<?php

namespace App\Filament\Resources\Coupons\Tables;

use App\Models\Coupon;
use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class CouponsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('code')
                    ->label('Kode Promo')
                    ->badge()
                    ->color('primary')
                    ->copyable()
                    ->searchable()
                    ->weight('bold'),

                TextColumn::make('name')
                    ->label('Keterangan')
                    ->placeholder('-')
                    ->searchable(),

                TextColumn::make('value')
                    ->label('Potongan')
                    ->formatStateUsing(fn (Coupon $record): string => $record->type === 'percentage'
                        ? "{$record->value}%"
                        : 'Rp '.number_format($record->value, 0, ',', '.'))
                    ->badge()
                    ->color('success'),

                TextColumn::make('min_purchase')
                    ->label('Min. Belanja')
                    ->money('IDR', locale: 'id')
                    ->sortable(),

                TextColumn::make('used_count')
                    ->label('Pemakaian')
                    ->formatStateUsing(fn (Coupon $record): string => $record->usage_limit !== null
                        ? "{$record->used_count} / {$record->usage_limit}"
                        : "{$record->used_count} / ∞"),

                TextColumn::make('expires_at')
                    ->label('Kedaluwarsa')
                    ->dateTime('d M Y, H:i')
                    ->placeholder('Selamanya')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->defaultSort('created_at', 'desc')
            ->filters([
                TernaryFilter::make('is_active')
                    ->label('Status Aktif'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
