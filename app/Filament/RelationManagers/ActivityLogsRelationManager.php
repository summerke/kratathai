<?php

namespace App\Filament\RelationManagers;

use App\Models\ActivityLog;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Illuminate\Database\Eloquent\Model;

/**
 * The log of an order or reservation: read-only, newest first, with who did what.
 */
class ActivityLogsRelationManager extends RelationManager
{
    protected static string $relationship = 'activityLogs';

    public static function getTitle(Model $ownerRecord, string $pageClass): string
    {
        return __('Log');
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
            ->columns([
                TextColumn::make('created_at')->label(__('When'))->dateTime('j M Y H:i')->sortable(),
                TextColumn::make('actor_type')->label(__('By'))->badge()
                    ->formatStateUsing(fn (ActivityLog $record): string => $record->actorLabel())
                    ->color(fn (string $state): string => match ($state) {
                        'admin' => 'info',
                        'guest' => 'success',
                        'email' => 'warning',
                        default => 'gray',
                    }),
                TextColumn::make('description')->label(__('What happened'))->wrap(),
            ]);
    }
}
