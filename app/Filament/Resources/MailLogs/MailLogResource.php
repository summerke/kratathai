<?php

namespace App\Filament\Resources\MailLogs;

use App\Filament\Resources\MailLogs\Pages\ListMailLogs;
use App\Filament\Resources\MailLogs\Tables\MailLogsTable;
use App\Models\MailLog;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

/**
 * Read-only: which mail went to whom and when, and which mails failed.
 */
class MailLogResource extends Resource
{
    protected static ?string $model = MailLog::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedEnvelope;

    protected static ?int $navigationSort = 90;

    public static function getNavigationGroup(): string|UnitEnum|null
    {
        return __('Restaurant');
    }

    public static function getNavigationLabel(): string
    {
        return __('Mail log');
    }

    public static function getModelLabel(): string
    {
        return __('email');
    }

    public static function getPluralModelLabel(): string
    {
        return __('emails');
    }

    public static function canCreate(): bool
    {
        return false;
    }

    public static function table(Table $table): Table
    {
        return MailLogsTable::configure($table);
    }

    public static function getPages(): array
    {
        return [
            'index' => ListMailLogs::route('/'),
        ];
    }
}
