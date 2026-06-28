<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SystemLogResource\Pages;
use App\Models\SystemLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SystemLogResource extends Resource
{
    protected static ?string $model = SystemLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-document-text';

    protected static ?string $navigationGroup = 'Sistema';

    protected static ?string $label = 'Log';

    protected static ?string $pluralLabel = 'Logs';

    public static function canAccess(): bool
    {
        return Auth::user()?->checkPermissionTo('access:SystemLogResource') ?? false;
    }

    public static function canCreate(): bool
    {
        return Auth::user()?->checkPermissionTo('create:SystemLogResource') ?? false;
    }

    public static function canEdit($record): bool
    {
        return Auth::user()?->checkPermissionTo('edit:SystemLogResource') ?? false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->checkPermissionTo('delete:SystemLogResource') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\Select::make('user_id')
                    ->label('Usuário')
                    ->relationship('user', 'name')
                    ->searchable(),
                Forms\Components\Select::make('system_unit_id')
                    ->label('Unidade')
                    ->relationship('unit', 'name')
                    ->searchable(),
                Forms\Components\TextInput::make('action')
                    ->label('Ação')
                    ->required()
                    ->maxLength(255),
                Forms\Components\TextInput::make('table_name')
                    ->label('Tabela')
                    ->maxLength(255),
                Forms\Components\TextInput::make('row_id')
                    ->label('ID do Registro')
                    ->numeric(),
                Forms\Components\Textarea::make('old_value')
                    ->label('Valores Anteriores')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('new_value')
                    ->label('Valores Novos')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('transaction_id')
                    ->label('Transaction ID'),
                Forms\Components\TextInput::make('ip_address')
                    ->label('IP')
                    ->maxLength(45),
                Forms\Components\Textarea::make('user_agent')
                    ->label('User Agent')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('user.name')
                    ->label('Usuário')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('unit.name')
                    ->label('Unidade')
                    ->searchable()
                    ->sortable(),
                Tables\Columns\TextColumn::make('action')
                    ->label('Ação')
                    ->searchable(),
                Tables\Columns\TextColumn::make('table_name')
                    ->label('Tabela')
                    ->searchable(),
                Tables\Columns\TextColumn::make('row_id')
                    ->label('ID Registro')
                    ->numeric()
                    ->sortable(),
                Tables\Columns\TextColumn::make('ip_address')
                    ->label('IP'),
                Tables\Columns\TextColumn::make('created_at')
                    ->label('Data/Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('user_id')
                    ->label('Usuário')
                    ->relationship('user', 'name'),
                Tables\Filters\SelectFilter::make('system_unit_id')
                    ->label('Unidade')
                    ->relationship('unit', 'name'),
                Tables\Filters\Filter::make('created_at')
                    ->label('Data')
                    ->form([
                        Forms\Components\DatePicker::make('created_from')
                            ->label('De'),
                        Forms\Components\DatePicker::make('created_until')
                            ->label('Até'),
                    ])
                    ->query(function ($query, array $data) {
                        return $query
                            ->when($data['created_from'], fn ($query) => $query->whereDate('created_at', '>=', $data['created_from']))
                            ->when($data['created_until'], fn ($query) => $query->whereDate('created_at', '<=', $data['created_until']));
                    }),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('created_at', 'desc');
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
            'index' => Pages\ListSystemLogs::route('/'),
            'create' => Pages\CreateSystemLog::route('/create'),
            'edit' => Pages\EditSystemLog::route('/{record}/edit'),
            'view' => Pages\ViewSystemLog::route('/{record}'),
        ];
    }
}
