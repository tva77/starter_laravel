<?php

namespace App\Filament\Resources\SystemRequestLogResource\Pages;

use App\Filament\Resources\SystemRequestLogResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditSystemRequestLog extends EditRecord
{
    protected static string $resource = SystemRequestLogResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
