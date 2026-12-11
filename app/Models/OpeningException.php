<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

/**
 * A date with other hours than the weekly schedule, or closed altogether (holiday, private party).
 */
#[Fillable(['date', 'is_closed', 'opens', 'closes', 'note'])]
class OpeningException extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'date' => 'date',
            'is_closed' => 'boolean',
        ];
    }
}
