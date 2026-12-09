<?php

namespace App\Filament\Resources\Orders\Schemas;

use App\Models\Order;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Status Pesanan & Pengiriman')
                    ->description('Kelola status transaksi, pembayaran, serta nomor resi pengiriman.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('order_number')
                            ->label('Nomor Pesanan')
                            ->default(fn (): string => 'VEL-'.strtoupper(substr(uniqid(), -6)))
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        Select::make('status')
                            ->label('Status Pesanan')
                            ->options([
                                'pending' => 'Menunggu Pembayaran',
                                'processing' => 'Diproses / Dikemas',
                                'shipped' => 'Dalam Pengiriman',
                                'delivered' => 'Terkirim / Selesai',
                                'cancelled' => 'Dibatalkan',
                            ])
                            ->default('pending')
                            ->required(),

                        Select::make('payment_status')
                            ->label('Status Pembayaran')
                            ->options([
                                'unpaid' => 'Belum Lunas',
                                'paid' => 'Lunas',
                                'refunded' => 'Refund / Dikembalikan',
                            ])
                            ->default('unpaid')
                            ->required(),

                        TextInput::make('tracking_number')
                            ->label('Nomor Resi Pengiriman')
                            ->placeholder('Contoh: VEL-JNE-12345678')
                            ->helperText('Nomor resi ini dapat dilacak langsung oleh pelanggan di halaman pelacakan pesanan.'),

                        FileUpload::make('payment_proof')
                            ->label('Bukti Pembayaran Pelanggan')
                            ->disk('public')
                            ->visibility('public')
                            ->directory('payment-proofs')
                            ->image()
                            ->openable()
                            ->downloadable()
                            ->columnSpanFull(),
                    ]),

                Section::make('Informasi Pelanggan & Alamat')
                    ->description('Detail penerima, metode pengiriman, pembayaran, serta total pesanan.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('customer_name')
                            ->label('Nama Pelanggan')
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        TextInput::make('customer_email')
                            ->label('Email Pelanggan')
                            ->email()
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        TextInput::make('customer_phone')
                            ->label('No. Telepon / WhatsApp')
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        TextInput::make('shipping_city')
                            ->label('Kota Tujuan')
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        TextInput::make('shipping_method')
                            ->label('Metode Pengiriman')
                            ->default('Bebas Ongkir')
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null),

                        TextInput::make('payment_method')
                            ->label('Metode Pembayaran')
                            ->default('manual_bank_transfer')
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null),

                        TextInput::make('subtotal')
                            ->label('Subtotal')
                            ->prefix('Rp')
                            ->numeric()
                            ->default(0)
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        TextInput::make('total_amount')
                            ->label('Total Pesanan')
                            ->prefix('Rp')
                            ->numeric()
                            ->default(0)
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required(),

                        Textarea::make('shipping_address')
                            ->label('Alamat Lengkap Pengiriman')
                            ->rows(3)
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->required()
                            ->columnSpanFull(),

                        Textarea::make('notes')
                            ->label('Catatan dari Pelanggan')
                            ->rows(2)
                            ->disabled(fn (?Order $record): bool => $record !== null)
                            ->dehydrated(fn (?Order $record): bool => $record === null)
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
