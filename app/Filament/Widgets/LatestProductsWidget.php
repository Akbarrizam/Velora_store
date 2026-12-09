<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LatestProductsWidget extends TableWidget
{
    protected static ?int $sort = 5;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->with('category')
                    ->latest()
                    ->limit(8)
            )
            ->heading('Histori Barang Baru Ditambahkan')
            ->description('Daftar produk terbaru yang baru saja dimasukkan ke katalog Velora.')
            ->paginated(false)
            ->columns([
                ImageColumn::make('image')
                    ->label('Foto')
                    ->disk('public')
                    ->circular(),

                TextColumn::make('name')
                    ->label('Nama Produk')
                    ->weight('bold')
                    ->description(fn (Product $record): string => $record->category?->name ?? 'Tanpa Kategori'),

                TextColumn::make('price')
                    ->label('Harga')
                    ->money('IDR', locale: 'id'),

                TextColumn::make('stock')
                    ->label('Stok')
                    ->badge()
                    ->color(fn (int $state): string => match (true) {
                        $state <= 0 => 'danger',
                        $state <= 5 => 'warning',
                        default => 'success',
                    })
                    ->formatStateUsing(fn (int $state): string => "{$state} pcs"),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),

                TextColumn::make('created_at')
                    ->label('Ditambahkan')
                    ->since()
                    ->description(fn (Product $record): string => $record->created_at->translatedFormat('d M Y, H:i')),
            ])
            ->recordActions([
                Action::make('edit')
                    ->label('Kelola')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->url(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
