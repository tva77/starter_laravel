<?php

namespace App\Filament\Resources\SystemSqlLogResource\Pages;

use App\Filament\Resources\SystemSqlLogResource;
use Filament\Resources\Pages\ListRecords;

class ListSystemSqlLogs extends ListRecords
{
    protected static string $resource = SystemSqlLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
