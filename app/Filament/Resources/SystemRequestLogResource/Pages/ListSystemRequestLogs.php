<?php

namespace App\Filament\Resources\SystemRequestLogResource\Pages;

use App\Filament\Resources\SystemRequestLogResource;
use Filament\Resources\Pages\ListRecords;

class ListSystemRequestLogs extends ListRecords
{
    protected static string $resource = SystemRequestLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
