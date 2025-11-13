<?php

namespace App\Filament\Resources\Barangs;

use App\Filament\Resources\Barangs\Pages\CreateBarang;
use App\Filament\Resources\Barangs\Pages\EditBarang;
use App\Filament\Resources\Barangs\Pages\ListBarangs;
use App\Models\Barang;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class BarangResource extends Resource
{
    protected static ?string $model = Barang::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedRectangleStack;

    public static function form(Schema $schema): Schema
    {
        return $schema->schema([
            \Filament\Forms\Components\TextInput::make('nama_barang')
                ->label('Nama Barang')
                ->required(),

            \Filament\Forms\Components\TextInput::make('kode_barang')
                ->label('Kode Barang')
                ->required(),

            \Filament\Forms\Components\TextInput::make('harga_barang')
                ->label('Harga Barang')
                ->numeric()
                ->required(),

            \Filament\Forms\Components\Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(3)
                ->nullable(),

            \Filament\Forms\Components\TextInput::make('stok')
                ->label('Stok')
                ->numeric()
                ->default(0)
                ->required(),

            // ✅ File upload yang benar
            \Filament\Forms\Components\FileUpload::make('gambar')
                ->label('Gambar Barang')
                ->disk('public') // gunakan disk "public"
                ->directory('barangs') // simpan di storage/app/public/barangs
                ->visibility('public')
                ->image()
                ->nullable(),
        ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                \Filament\Tables\Columns\TextColumn::make('nama_barang')
                    ->label('Nama Barang')
                    ->sortable()
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('kode_barang')
                    ->label('Kode Barang')
                    ->sortable()
                    ->searchable(),

                \Filament\Tables\Columns\TextColumn::make('harga_barang')
                    ->label('Harga')
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->wrap(),

                \Filament\Tables\Columns\TextColumn::make('stok')
                    ->label('Stok')
                    ->sortable(),

                // ✅ pastikan path gambar benar
                \Filament\Tables\Columns\ImageColumn::make('gambar')
                    ->label('Gambar')
                    ->size(60)
                    ->rounded()
                    ->getStateUsing(fn ($record) => asset('storage/' . $record->gambar)),

                \Filament\Tables\Columns\TextColumn::make('created_at')
                    ->label('Created At')
                    ->dateTime()
                    ->sortable(),

                \Filament\Tables\Columns\TextColumn::make('updated_at')
                    ->label('Updated At')
                    ->dateTime()
                    ->sortable(),
            ])
            ->filters([])
            ->actions([])
            ->bulkActions([]);
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBarangs::route('/'),
            'create' => CreateBarang::route('/create'),
            'edit' => EditBarang::route('/{record}/edit'),
        ];
    }
}
