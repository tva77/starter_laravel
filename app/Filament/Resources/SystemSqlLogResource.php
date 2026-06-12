<?php

namespace App\Filament\Resources;

use App\Filament\Resources\SystemSqlLogResource\Pages;
use App\Models\SystemSqlLog;
use Filament\Forms;
use Filament\Forms\Form;
use Filament\Resources\Resource;
use Filament\Tables;
use Filament\Tables\Table;
use Illuminate\Support\Facades\Auth;

class SystemSqlLogResource extends Resource
{
    protected static ?string $model = SystemSqlLog::class;

    protected static ?string $navigationIcon = 'heroicon-o-circle-stack';

    protected static ?string $navigationGroup = 'Sistema';

    protected static ?string $label = 'SQL Log';

    protected static ?string $pluralLabel = 'SQL Logs';

    protected static ?int $navigationSort = 3;

    public static function canAccess(): bool
    {
        return Auth::user()?->checkPermissionTo('access:SystemSqlLogResource') ?? false;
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
        return Auth::user()?->checkPermissionTo('delete:SystemSqlLogResource') ?? false;
    }

    public static function form(Form $form): Form
    {
        return $form
            ->schema([
                Forms\Components\TextInput::make('statement_type')
                    ->label('Tipo'),
                Forms\Components\TextInput::make('login')
                    ->label('Usuário'),
                Forms\Components\TextInput::make('execution_time')
                    ->label('Tempo (ms)')
                    ->suffix('ms'),
                Forms\Components\DateTimePicker::make('logdate')
                    ->label('Data/Hora'),
                Forms\Components\Textarea::make('sql_command')
                    ->label('SQL')
                    ->columnSpanFull(),
                Forms\Components\Textarea::make('log_trace')
                    ->label('Stack Trace')
                    ->columnSpanFull(),
            ]);
    }

    public static function table(Table $table): Table
    {
        return $table
            ->columns([
                Tables\Columns\TextColumn::make('statement_type')
                    ->label('Tipo')
                    ->badge()
                    ->color(fn (string $state): string => match ($state) {
                        'SELECT' => 'info',
                        'INSERT' => 'success',
                        'UPDATE' => 'warning',
                        'DELETE' => 'danger',
                        default => 'gray',
                    })
                    ->sortable(),
                Tables\Columns\TextColumn::make('sql_command')
                    ->label('SQL')
                    ->limit(70)
                    ->searchable()
                    ->tooltip(fn ($record) => $record->sql_command),
                Tables\Columns\TextColumn::make('login')
                    ->label('Usuário')
                    ->searchable()
                    ->default('—'),
                Tables\Columns\TextColumn::make('execution_time')
                    ->label('Tempo')
                    ->formatStateUsing(fn ($state) => $state !== null ? number_format($state, 2).' ms' : '—')
                    ->sortable(),
                Tables\Columns\TextColumn::make('logdate')
                    ->label('Data/Hora')
                    ->dateTime('d/m/Y H:i:s')
                    ->sortable(),
            ])
            ->filters([
                Tables\Filters\SelectFilter::make('statement_type')
                    ->label('Tipo')
                    ->options([
                        'INSERT' => 'INSERT',
                        'UPDATE' => 'UPDATE',
                        'DELETE' => 'DELETE',
                        'OTHER' => 'OTHER',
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
                Tables\Filters\Filter::make('slow')
                    ->label('Queries lentas (> 100ms)')
                    ->query(fn ($query) => $query->where('execution_time', '>', 100)),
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
            'index' => Pages\ListSystemSqlLogs::route('/'),
            'view' => Pages\ViewSystemSqlLog::route('/{record}'),
        ];
    }
}
