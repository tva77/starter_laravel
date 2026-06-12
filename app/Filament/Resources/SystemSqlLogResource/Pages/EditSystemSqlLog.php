<?php

namespace App\Filament\Resources\SystemSqlLogResource\Pages;

use App\Filament\Resources\SystemSqlLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSystemSqlLog extends EditRecord
{
    protected static string $resource = SystemSqlLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
