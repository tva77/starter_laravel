<?php

namespace App\Filament\Resources\SystemRequestLogResource\Pages;

use App\Filament\Resources\SystemRequestLogResource;
use Filament\Resources\Pages\ViewRecord;

class ViewSystemRequestLog extends ViewRecord
{
    protected static string $resource = SystemRequestLogResource::class;

    protected function getHeaderActions(): array
    {
        return [];
    }
}
