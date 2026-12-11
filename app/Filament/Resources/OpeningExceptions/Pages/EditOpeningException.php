<?php

namespace App\Filament\Resources\OpeningExceptions\Pages;

use App\Filament\Resources\OpeningExceptions\OpeningExceptionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditOpeningException extends EditRecord
{
    protected static string $resource = OpeningExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
