<?php

namespace App\Filament\RelationManagers;

use App\Filament\Resources\MailLogs\Tables\MailLogsTable;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * The emails sent about an order or reservation: read-only, newest first.
 */
class MailLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'mailLogs';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Emails');
    }

    public function isReadOnly(): bool
    {
        return true;
    }

    public function table(Table $table): Table
    {
        return $table
            ->defaultSort('id', 'desc')
            ->paginated([10, 25, 50])
            ->columns(MailLogsTable::columns());
    }
}
