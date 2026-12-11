<?php

namespace App\Filament\Resources\MenuCardSections\Pages;

use App\Filament\Resources\MenuCardSections\MenuCardSectionResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditMenuCardSection extends EditRecord
{
    protected static string $resource = MenuCardSectionResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
