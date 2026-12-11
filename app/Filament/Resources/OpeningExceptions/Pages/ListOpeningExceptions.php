<?php

namespace App\Filament\Resources\OpeningExceptions\Pages;

use App\Filament\Resources\OpeningExceptions\OpeningExceptionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListOpeningExceptions extends ListRecords
{
    protected static string $resource = OpeningExceptionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
