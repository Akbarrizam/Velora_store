<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Products\ProductResource;
use App\Models\Product;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;

class LowStockAlertWidget extends TableWidget
{
    protected static ?int $sort = 4;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Product::query()
                    ->with('category')
                    ->where('stock', '<=', 5)
                    ->orderBy('stock', 'asc')
                    ->orderBy('updated_at', 'desc')
            )
            ->heading('Peringatan Stok Menipis & Habis')
            ->description('Produk dengan sisa stok <= 5 pcs yang perlu segera diisi ulang agar penjualan tidak terhambat.')
            ->paginated(false)
            ->emptyStateHeading('Semua stok produk aman')
            ->emptyStateDescription('Tidak ada produk dengan stok menipis atau habis saat ini.')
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
                    ->label('Sisa Stok')
                    ->badge()
                    ->color(fn (int $state): string => $state <= 0 ? 'danger' : 'warning')
                    ->formatStateUsing(fn (int $state): string => $state <= 0 ? 'Habis (0 pcs)' : "{$state} pcs"),

                IconColumn::make('is_active')
                    ->label('Aktif')
                    ->boolean(),
            ])
            ->recordActions([
                Action::make('restock')
                    ->label('Tambah Stok')
                    ->icon(Heroicon::OutlinedPlusCircle)
                    ->color('primary')
                    ->schema([
                        TextInput::make('add_stock')
                            ->label('Jumlah Stok Ditambahkan')
                            ->numeric()
                            ->minValue(1)
                            ->default(10)
                            ->suffix('pcs')
                            ->required(),
                    ])
                    ->action(function (Product $record, array $data): void {
                        $record->increment('stock', (int) $data['add_stock']);

                        Notification::make()
                            ->title("Stok {$record->name} berhasil ditambah")
                            ->success()
                            ->send();
                    }),

                Action::make('edit')
                    ->label('Kelola')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('gray')
                    ->url(fn (Product $record): string => ProductResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
