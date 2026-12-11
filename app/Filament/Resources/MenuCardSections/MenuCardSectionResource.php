<?php

namespace App\Filament\Resources\MenuCardSections;

use App\Filament\Resources\MenuCardSections\Pages\CreateMenuCardSection;
use App\Filament\Resources\MenuCardSections\Pages\EditMenuCardSection;
use App\Filament\Resources\MenuCardSections\Pages\ListMenuCardSections;
use App\Filament\Resources\MenuCardSections\Schemas\MenuCardSectionForm;
use App\Filament\Resources\MenuCardSections\Tables\MenuCardSectionsTable;
use App\Models\MenuCardSection;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/**
 * The menu card on the website: what guests can eat and drink in the restaurant, apart from the order menu.
 */
class MenuCardSectionResource extends Resource
{
    protected static ?string $model = MenuCardSection::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBookOpen;

    protected static ?int $navigationSort = 1;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Website');
    }

    public static function getNavigationLabel(): string
    {
        return __('Menu card');
    }

    public static function getModelLabel(): string
    {
        return __('menu card section');
    }

    public static function getPluralModelLabel(): string
    {
        return __('menu card sections');
    }

    public static function form(Schema $schema): Schema
    {
        return MenuCardSectionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MenuCardSectionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMenuCardSections::route('/'),
            'create' => CreateMenuCardSection::route('/create'),
            'edit' => EditMenuCardSection::route('/{record}/edit'),
        ];
    }
}
