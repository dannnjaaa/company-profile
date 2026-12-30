<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ArtikelResource\Pages;
use App\Models\Artikel;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables\Table;
use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Tables\Columns\ImageColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables;

class ArtikelResource extends Resource
{
    protected static ?string $model = Artikel::class;

    protected static ?string $navigationIcon  = 'heroicon-o-document-text';
    protected static ?string $navigationLabel = 'Artikel';
    protected static ?string $pluralLabel     = 'Artikel';
    protected static ?string $navigationGroup = 'Konten';

    /* ======================
     | FORM
     ====================== */
    public static function form(Form $form): Form
    {
        return $form->schema([
            FileUpload::make('path_img')
                ->label('Gambar Artikel')
                ->image()
                ->disk('public')
                ->directory('artikel')
                ->imagePreviewHeight('200')
                ->maxSize(2048)
                ->required(),

            TextInput::make('judul')
                ->label('Judul')
                ->required()
                ->maxLength(255),

            Textarea::make('deskripsi')
                ->label('Deskripsi')
                ->rows(6)
                ->required(),
        ]);
    }

    /* ======================
     | TABLE
     ====================== */
    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                ImageColumn::make('path_img')
                    ->label('Gambar')
                    ->disk('public')
                    ->height(60)
                    ->circular(),

                TextColumn::make('judul')
                    ->label('Judul')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50),

                TextColumn::make('created_at')
                    ->label('Dibuat')
                    ->dateTime('d M Y')
                    ->sortable(),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    /* ======================
     | RELATIONS
     ====================== */
    public static function getRelations(): array
    {
        return [];
    }

    /* ======================
     | PAGES
     ====================== */
    public static function getPages(): array
    {
        return [
            'index'  => Pages\ListArtikels::route('/'),
            'create' => Pages\CreateArtikel::route('/create'),
            'edit'   => Pages\EditArtikel::route('/{record}/edit'),
        ];
    }
}
