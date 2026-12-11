<?php

namespace App\Models;

use App\Enums\AnnouncementDisplay;
use App\Enums\AnnouncementType;
use Database\Factories\AnnouncementFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

/**
 * A message shown on every shop page, as a bar at the top or as a popup.
 */
#[Fillable(['title', 'body', 'image_path', 'type', 'display', 'link_url', 'link_label', 'is_active', 'is_dismissible', 'starts_at', 'ends_at', 'sort_order'])]
class Announcement extends Model
{
    /** @use HasFactory<AnnouncementFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'type' => AnnouncementType::class,
            'display' => AnnouncementDisplay::class,
            'is_active' => 'boolean',
            'is_dismissible' => 'boolean',
            'starts_at' => 'datetime',
            'ends_at' => 'datetime',
        ];
    }

    /**
     * Active and inside its optional time window.
     *
     * @param  Builder<Announcement>  $query
     */
    public function scopeVisible(Builder $query): void
    {
        $query->where('is_active', true)
            ->where(fn (Builder $query) => $query->whereNull('starts_at')->orWhere('starts_at', '<=', now()))
            ->where(fn (Builder $query) => $query->whereNull('ends_at')->orWhere('ends_at', '>', now()));
    }

    /**
     * @param  Builder<Announcement>  $query
     */
    public function scopeDisplayedAs(Builder $query, AnnouncementDisplay $display): void
    {
        $query->where('display', $display);
    }

    public function imageUrl(): ?string
    {
        if (blank($this->image_path)) {
            return null;
        }

        return Storage::disk('public')->url($this->image_path);
    }

    /**
     * Changes whenever the text changes, so a dismissed banner shows again after an edit.
     */
    public function dismissKey(): string
    {
        return 'announcement-'.$this->id.'-'.substr(md5($this->title.$this->body), 0, 8);
    }
}
