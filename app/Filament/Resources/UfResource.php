<?php

namespace App\Filament\Resources;

use App\Filament\Resources\UfResource\Pages;
use App\Models\Uf;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class UfResource extends Resource
{
    protected static ?string $model = Uf::class;

    protected static ?string $navigationIcon = 'heroicon-o-map';

    protected static ?string $modelLabel = 'UF';

    protected static ?string $pluralModelLabel = 'UFs';

    protected static ?string $navigationGroup = 'Localidades';

    protected static ?int $navigationSort = 10;

    public static function canAccess(): bool
    {
        return Auth::user()?->checkPermissionTo('access:UfResource') ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->checkPermissionTo('create:UfResource') ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->checkPermissionTo('edit:UfResource') ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->checkPermissionTo('delete:UfResource') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('sigla')
                    ->label('Sigla')
                    ->required()
                    ->maxLength(2)
                    ->unique(ignoreRecord: true)
                    ->uppercase(),
                Forms\Components\TextInput::make('nome')
                    ->label('Nome')
                    ->required()
                    ->maxLength(255),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('sigla')
                    ->label('Sigla')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('nome')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('cidades_count')
                    ->label('Cidades')
                    ->counts('cidades'),
            ])
            ->filters([])
            ->actions([
                Tables\Actions\EditAction::make(),
                Tables\Actions\DeleteAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ]);
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListUfs::route('/'),
            'create' => Pages\CreateUf::route('/create'),
            'edit' => Pages\EditUf::route('/{record}/edit'),
        ];
    }
}
