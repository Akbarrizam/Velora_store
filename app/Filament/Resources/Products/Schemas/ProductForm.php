<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Informasi Produk')
                    ->description('Masukkan detail nama, kategori, slug, dan deskripsi produk.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        Select::make('category_id')
                            ->label('Kategori')
                            ->relationship('category', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),

                        TextInput::make('name')
                            ->label('Nama Produk')
                            ->placeholder('Contoh: Sepatu Sneakers Casual')
                            ->required()
                            ->live(onBlur: true)
                            ->afterStateUpdated(fn (?string $state, callable $set) => $set('slug', Str::slug($state ?? ''))),

                        TextInput::make('slug')
                            ->label('Slug URL')
                            ->required()
                            ->unique(ignoreRecord: true),

                        Toggle::make('is_active')
                            ->label('Status Produk Aktif')
                            ->helperText('Produk aktif akan langsung tampil di halaman toko.')
                            ->default(true)
                            ->required(),

                        Textarea::make('description')
                            ->label('Deskripsi Produk')
                            ->placeholder('Jelaskan spesifikasi, bahan, dan keunggulan produk...')
                            ->rows(4)
                            ->columnSpanFull(),
                    ]),

                Section::make('Harga, Stok & Foto Produk')
                    ->description('Atur harga jual, jumlah stok tersedia, dan foto utama produk.')
                    ->columns(2)
                    ->columnSpanFull()
                    ->schema([
                        TextInput::make('price')
                            ->label('Harga Jual')
                            ->required()
                            ->numeric()
                            ->prefix('Rp'),

                        TextInput::make('stock')
                            ->label('Jumlah Stok')
                            ->required()
                            ->numeric()
                            ->suffix('pcs')
                            ->default(0),

                        FileUpload::make('image')
                            ->label('Foto Produk')
                            ->image()
                            ->disk('public')
                            ->visibility('public')
                            ->directory('products')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
