<?php

namespace App\Filament\Widgets;

use App\Filament\Resources\Orders\OrderResource;
use App\Models\Order;
use Filament\Actions\Action;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Contracts\View\View;

class LatestOrdersWidget extends TableWidget
{
    protected static ?int $sort = 3;

    protected int|string|array $columnSpan = 'full';

    public function table(Table $table): Table
    {
        return $table
            ->query(
                Order::query()
                    ->latest()
                    ->limit(8)
            )
            ->heading('Pesanan Terbaru & Aksi Cepat')
            ->description('Pantau pesanan masuk terbaru, verifikasi pembayaran, dan input nomor resi langsung dari dasbor.')
            ->paginated(false)
            ->emptyStateHeading('Belum ada pesanan masuk')
            ->emptyStateDescription('Pesanan baru dari pelanggan akan otomatis muncul di sini.')
            ->columns([
                TextColumn::make('order_number')
                    ->label('No. Pesanan')
                    ->weight('bold')
                    ->copyable(),

                TextColumn::make('customer_name')
                    ->label('Pelanggan')
                    ->weight('bold')
                    ->description(fn (Order $record): string => "{$record->customer_phone} • {$record->shipping_city}"),

                TextColumn::make('total_amount')
                    ->label('Total')
                    ->money('IDR', locale: 'id')
                    ->weight('bold'),

                TextColumn::make('payment_status')
                    ->label('Pembayaran')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'unpaid' => 'danger',
                        'paid' => 'success',
                        'refunded' => 'gray',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'unpaid' => 'Belum Lunas',
                        'paid' => 'Lunas',
                        'refunded' => 'Refund',
                        default => ucfirst($state),
                    }),

                TextColumn::make('status')
                    ->label('Status Pesanan')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'pending' => 'warning',
                        'processing' => 'info',
                        'shipped' => 'primary',
                        'completed', 'delivered' => 'success',
                        'cancelled' => 'danger',
                        default => 'gray',
                    })
                    ->formatStateUsing(fn (string $state): string => match ($state) {
                        'pending' => 'Menunggu Pembayaran',
                        'processing' => 'Diproses',
                        'shipped' => 'Dikirim',
                        'completed', 'delivered' => 'Selesai',
                        'cancelled' => 'Dibatalkan',
                        default => ucfirst($state),
                    }),

                TextColumn::make('tracking_number')
                    ->label('No. Resi')
                    ->placeholder('- Belum ada -')
                    ->copyable(),

                ImageColumn::make('payment_proof')
                    ->label('Bukti Bayar')
                    ->disk('public')
                    ->height(40)
                    ->width(40)
                    ->square()
                    ->placeholder('Belum ada'),

                TextColumn::make('created_at')
                    ->label('Waktu Order')
                    ->since()
                    ->description(fn (Order $record): string => $record->created_at->translatedFormat('d M Y, H:i')),
            ])
            ->recordActions([
                Action::make('viewProof')
                    ->label('Lihat Bukti')
                    ->icon(Heroicon::OutlinedEye)
                    ->color('info')
                    ->visible(fn (Order $record): bool => filled($record->payment_proof))
                    ->modalHeading('Preview Bukti Pembayaran')
                    ->modalContent(fn (Order $record): View => view('filament.modals.payment-proof', ['order' => $record]))
                    ->modalSubmitAction(false)
                    ->modalCancelActionLabel('Tutup'),

                Action::make('markPaid')
                    ->label('Tandai Lunas')
                    ->icon(Heroicon::OutlinedCheckCircle)
                    ->color('success')
                    ->visible(fn (Order $record): bool => $record->payment_status === 'unpaid' && $record->status !== 'cancelled')
                    ->requiresConfirmation()
                    ->modalHeading('Konfirmasi Pembayaran Lunas')
                    ->modalDescription('Tandai pesanan ini sebagai lunas? Jika status masih menunggu, pesanan akan otomatis diproses.')
                    ->modalContent(fn (Order $record): ?View => filled($record->payment_proof) ? view('filament.modals.payment-proof', ['order' => $record]) : null)
                    ->action(function (Order $record): void {
                        $record->update([
                            'payment_status' => 'paid',
                            'status' => $record->status === 'pending' ? 'processing' : $record->status,
                        ]);

                        Notification::make()
                            ->title('Pembayaran berhasil ditandai lunas')
                            ->success()
                            ->send();
                    }),

                Action::make('shipOrder')
                    ->label('Input Resi')
                    ->icon(Heroicon::OutlinedTruck)
                    ->color('primary')
                    ->visible(fn (Order $record): bool => in_array($record->status, ['pending', 'processing'], true))
                    ->schema([
                        TextInput::make('tracking_number')
                            ->label('Nomor Resi Pengiriman')
                            ->default(fn (Order $record): ?string => $record->tracking_number)
                            ->placeholder('Contoh: VEL-JNE-12345678')
                            ->required(),
                    ])
                    ->action(function (Order $record, array $data): void {
                        $record->update([
                            'tracking_number' => $data['tracking_number'],
                            'status' => 'shipped',
                        ]);

                        Notification::make()
                            ->title('Nomor resi disimpan & pesanan dikirim')
                            ->success()
                            ->send();
                    }),

                Action::make('completeOrder')
                    ->label('Selesai')
                    ->icon(Heroicon::OutlinedCheckBadge)
                    ->color('success')
                    ->visible(fn (Order $record): bool => $record->status === 'shipped')
                    ->requiresConfirmation()
                    ->modalHeading('Selesaikan Pesanan')
                    ->modalDescription('Tandai pesanan ini telah diterima dan selesai?')
                    ->action(function (Order $record): void {
                        $record->update([
                            'status' => 'completed',
                            'payment_status' => 'paid',
                        ]);

                        Notification::make()
                            ->title('Pesanan ditandai selesai')
                            ->success()
                            ->send();
                    }),

                Action::make('edit')
                    ->label('Detail')
                    ->icon(Heroicon::OutlinedPencilSquare)
                    ->color('gray')
                    ->url(fn (Order $record): string => OrderResource::getUrl('edit', ['record' => $record])),
            ]);
    }
}
