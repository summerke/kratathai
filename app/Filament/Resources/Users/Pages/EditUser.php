<?php

namespace App\Filament\Resources\Users\Pages;

use App\Filament\Resources\Users\UserResource;
use App\Models\User;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;
use Illuminate\Database\Eloquent\Model;

class EditUser extends EditRecord
{
    protected static string $resource = UserResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make()
                ->hidden(fn (User $record): bool => $record->is(auth()->user())),
        ];
    }

    /**
     * is_admin is not fillable, so it is set here on purpose; an admin can never remove their own access.
     *
     * @param  array<string, mixed>  $data
     */
    protected function handleRecordUpdate(Model $record, array $data): Model
    {
        $isAdmin = (bool) ($data['is_admin'] ?? $record->is_admin);
        unset($data['is_admin']);

        $record->fill($data);

        if (! $record->is(auth()->user())) {
            $record->forceFill(['is_admin' => $isAdmin]);
        }

        $record->save();

        return $record;
    }
}
