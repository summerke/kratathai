<?php

namespace App\Filament\Resources\OpeningExceptions;

use App\Filament\Resources\OpeningExceptions\Pages\CreateOpeningException;
use App\Filament\Resources\OpeningExceptions\Pages\EditOpeningException;
use App\Filament\Resources\OpeningExceptions\Pages\ListOpeningExceptions;
use App\Filament\Resources\OpeningExceptions\Schemas\OpeningExceptionForm;
use App\Filament\Resources\OpeningExceptions\Tables\OpeningExceptionsTable;
use App\Models\OpeningException;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class OpeningExceptionResource extends Resource
{
    protected static ?string $model = OpeningException::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static ?int $navigationSort = 10;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Restaurant');
    }

    public static function getModelLabel(): string
    {
        return __('exception day');
    }

    public static function getPluralModelLabel(): string
    {
        return __('exception days');
    }

    public static function form(Schema $schema): Schema
    {
        return OpeningExceptionForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return OpeningExceptionsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListOpeningExceptions::route('/'),
            'create' => CreateOpeningException::route('/create'),
            'edit' => EditOpeningException::route('/{record}/edit'),
        ];
    }
}
