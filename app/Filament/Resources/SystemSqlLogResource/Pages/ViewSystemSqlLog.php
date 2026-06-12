<?php

namespace App\Filament\Resources\SystemSqlLogResource\Pages;

use App\Filament\Resources\SystemSqlLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewSystemSqlLog extends ViewRecord
{
    protected static string $resource = SystemSqlLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
