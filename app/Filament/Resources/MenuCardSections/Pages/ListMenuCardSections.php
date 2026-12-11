<?php

namespace App\Filament\Resources\MenuCardSections\Pages;

use App\Filament\Resources\MenuCardSections\MenuCardSectionResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListMenuCardSections extends ListRecords
{
    protected static string $resource = MenuCardSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
