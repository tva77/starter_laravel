<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SystemRequestLogResource\Pages;
use App\Models\SystemRequestLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SystemRequestLogResource extends Resource
{
    protected static ?string $model = SystemRequestLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-arrow-path';

    protected static ?string $navigationGroup = 'Sistema';

    protected static ?string $label = 'Request Log';

    protected static ?string $pluralLabel = 'Request Logs';

    protected static ?int $navigationSort = 2;

    public static function canAccess(): bool
    {
        return Auth::user()?->checkPermissionTo('access:SystemRequestLogResource') ?? false;
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function canEdit($record): bool
    {
        return false;
    }

    public static function canDelete($record): bool
    {
        return Auth::user()?->checkPermissionTo('delete:SystemRequestLogResource') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('request_method')
                    ->label('Método'),
                Forms\Components\TextInput::make('endpoint')
                    ->label('Endpoint')
                    ->columnSpanFull(),
                Forms\Components\TextInput::make('login')
                    ->label('Usuário'),
                Forms\Components\TextInput::make('access_ip')
                    ->label('IP'),
                Forms\Components\TextInput::make('request_duration')
                    ->label('Duração (ms)')
                    ->suffix('ms'),
                Forms\Components\DateTimePicker::make('logdate')
                    ->label('Data/Hora'),
                Forms\Components\Textarea::make('request_uri')
                    ->label('URI')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('query_string')
                    ->label('Query String')
                    ->columnSpanFull(),
                Forms\Components\KeyValue::make('request_headers')
                    ->label('Headers')
                    ->columnSpanFull(),
                Forms\Components\KeyValue::make('request_body')
                    ->label('Body')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('request_method')
                    ->label('Método')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'GET' => 'success',
                        'POST' => 'warning',
                        'DELETE' => 'danger',
                        default => 'info',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('endpoint')
                    ->label('Endpoint')
                    ->searchable()
                    ->limit(50),
                Tables\Columns\TextColumn::make('login')
                    ->label('Usuário')
                    ->searchable()
                    ->default('—'),
                Tables\Columns\TextColumn::make('access_ip')
                    ->label('IP'),
                Tables\Columns\TextColumn::make('request_duration')
                    ->label('Duração')
                    ->suffix(' ms')
                    ->sortable(),
                Tables\Columns\TextColumn::make('logdate')
                    ->label('Data/Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('request_method')
                    ->label('Método')
                    ->options([
                        'GET' => 'GET',
                        'POST' => 'POST',
                        'PUT' => 'PUT',
                        'PATCH' => 'PATCH',
                        'DELETE' => 'DELETE',
                    ]),
                Tables\Filters\Filter::make('logdate')
                    ->label('Data')
                    ->form([
                        Forms\Components\DatePicker::make('from')->label('De'),
                        Forms\Components\DatePicker::make('until')->label('Até'),
                    ])
                    ->query(fn ($query, array $data) => $query
                        ->when($data['from'], fn ($q) => $q->whereDate('logdate', '>=', $data['from']))
                        ->when($data['until'], fn ($q) => $q->whereDate('logdate', '<=', $data['until']))
                    ),
                Tables\Filters\Filter::make('authenticated')
                    ->label('Apenas autenticados')
                    ->query(fn ($query) => $query->whereNotNull('login')),
            ])
            ->actions([
                Tables\Actions\ViewAction::make(),
            ])
            ->bulkActions([
                Tables\Actions\BulkActionGroup::make([
                    Tables\Actions\DeleteBulkAction::make(),
                ]),
            ])
            ->defaultSort('logdate', 'desc');
    }

    public static function getRelations(): array
    {
        return [];
    }

    public static function getPages(): array
    {
        return [
            'index' => Pages\ListSystemRequestLogs::route('/'),
            'view' => Pages\ViewSystemRequestLog::route('/{record}'),
        ];
    }
}
