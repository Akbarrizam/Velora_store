<?php

namespace App\Filament\Resources\Coupons\Schemas;

use App\Models\Coupon;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Detail Kode Promo')
                    ->description('Buat kode voucher dan atur jenis potongan diskon (persentase atau nominal rupiah).')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('code')
                            ->label('Kode Kupon')
                            ->placeholder('Contoh: VELORA10 atau HEMAT25K')
                            ->required()
                            ->maxLength(50)
                            ->unique(ignoreRecord: true)
                            ->dehydrateStateUsing(fn (string $state): string => strtoupper(trim($state)))
                            ->helperText('Otomatis disimpan dalam huruf kapital tanpa spasi berlebih.'),

                        TextInput::make('name')
                            ->label('Nama / Keterangan Promo')
                            ->placeholder('Contoh: Diskon Spesial Akhir Tahun 10%')
                            ->maxLength(120),

                        Select::make('type')
                            ->label('Jenis Diskon')
                            ->options([
                                'percentage' => 'Persentase (%)',
                                'fixed' => 'Potongan Nominal (Rp)',
                            ])
                            ->default('percentage')
                            ->live()
                            ->required(),

                        TextInput::make('value')
                            ->label('Nilai Diskon')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(fn (callable $get): ?int => $get('type') === 'percentage' ? 100 : null)
                            ->prefix(fn (callable $get): ?string => $get('type') === 'fixed' ? 'Rp' : null)
                            ->suffix(fn (callable $get): ?string => $get('type') === 'percentage' ? '%' : null)
                            ->required(),

                        Toggle::make('is_active')
                            ->label('Kupon Aktif')
                            ->helperText('Nonaktifkan jika promo ingin dihentikan sementara.')
                            ->default(true)
                            ->required(),
                    ]),

                Section::make('Syarat & Masa Berlaku')
                    ->description('Atur minimal belanja, batas maksimal potongan, kuota penggunaan, dan periode aktif kupon.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('min_purchase')
                            ->label('Minimal Belanja')
                            ->numeric()
                            ->prefix('Rp')
                            ->default(0)
                            ->minValue(0)
                            ->required(),

                        TextInput::make('max_discount')
                            ->label('Maksimal Potongan (Opsional)')
                            ->numeric()
                            ->prefix('Rp')
                            ->minValue(0)
                            ->helperText('Cocok untuk kupon persentase agar potongan tetap terkendali.'),

                        TextInput::make('usage_limit')
                            ->label('Batas Kuota Pemakaian (Opsional)')
                            ->numeric()
                            ->minValue(1)
                            ->helperText('Kosongkan jika kupon boleh dipakai tanpa batas jumlah.'),

                        TextInput::make('used_count')
                            ->label('Sudah Dipakai')
                            ->numeric()
                            ->minValue(0)
                            ->default(0)
                            ->dehydrateStateUsing(fn (mixed $state): int => (int) ($state ?? 0))
                            ->disabled(fn (?Coupon $record): bool => $record === null)
                            ->dehydrated(fn (?Coupon $record): bool => $record !== null),

                        DateTimePicker::make('starts_at')
                            ->label('Berlaku Mulai (Opsional)')
                            ->native(false),

                        DateTimePicker::make('expires_at')
                            ->label('Berlaku Hingga (Opsional)')
                            ->native(false)
                            ->afterOrEqual('starts_at'),
                    ]),
            ]);
    }
}
