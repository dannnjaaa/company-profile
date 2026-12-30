<?php

namespace App\Filament\Resources;

use App\Filament\Resources\ProfilResource\Pages;
use App\Filament\Resources\ProfilResource\RelationManagers;
use App\Models\Profil;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\SoftDeletingScope;

class ProfilResource extends Resource
{
    protected static ?string $model = Profil::class;

    protected static ?string $navigationIcon = 'heroicon-o-building-office-2';

    protected static ?string $navigationLabel = 'Profil Perusahaan';

    protected static ?string $modelLabel = 'Profil Perusahaan';

    protected static ?string $pluralModelLabel = 'Profil Perusahaan';

    protected static ?int $navigationSort = 1;

    public static function canCreate(): bool
    {
        return false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Section::make('Gambar Profil')
                    ->schema([
                        Forms\Components\FileUpload::make('path_img')
                            ->label('Gambar Perusahaan')
                            ->image()
                            ->directory('profil_img')
                            ->imageEditor()
                            ->imageEditorAspectRatios([
                                '16:9',
                                '4:3',
                            ])
                            ->maxSize(2048)
                            ->columnSpanFull()
                            ->required(),
                    ]),

                Forms\Components\Section::make('Deskripsi Perusahaan')
                    ->schema([
                        Forms\Components\Textarea::make('deskripsi')
                            ->label('Deskripsi')
                            ->rows(5)
                            ->maxLength(1000)
                            ->columnSpanFull()
                            ->required()
                            ->helperText('Jelaskan tentang perusahaan Anda'),
                    ]),

                Forms\Components\Section::make('Visi & Misi')
                    ->schema([
                        Forms\Components\Textarea::make('visi')
                            ->label('Visi Perusahaan')
                            ->rows(4)
                            ->maxLength(500)
                            ->required()
                            ->helperText('Tuliskan visi perusahaan'),

                        Forms\Components\Textarea::make('misi')
                            ->label('Misi Perusahaan')
                            ->rows(6)
                            ->maxLength(1000)
                            ->required()
                            ->helperText('Tuliskan misi perusahaan (bisa gunakan bullet points)'),
                    ])
                    ->columns(2),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\ImageColumn::make('path_img')
                    ->label('Gambar')
                    ->circular()
                    ->size(60),

                Tables\Columns\TextColumn::make('deskripsi')
                    ->label('Deskripsi')
                    ->limit(50)
                    ->wrap(),

                Tables\Columns\TextColumn::make('visi')
                    ->label('Visi')
                    ->limit(40),

                Tables\Columns\TextColumn::make('misi')
                    ->label('Misi')
                    ->limit(40),

                Tables\Columns\TextColumn::make('updated_at')
                    ->label('Terakhir Update')
                    ->dateTime('d M Y H:i')
                    ->toggleable(),
            ])
            ->filters([
                //
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
                Tables\Actions\EditAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->emptyStateHeading('Belum ada data profil')
            ->emptyStateDescription('Silakan tambahkan profil perusahaan')
            ->emptyStateIcon('heroicon-o-building-office-2');
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListProfils::route('/'),
            'create' => Pages\CreateProfil::route('/create'),
            'edit' => Pages\EditProfil::route('/{record}/edit'),
        ];
    }
}