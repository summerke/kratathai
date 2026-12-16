<?php

namespace App\Models;

use App\Enums\MailStatus;
use App\Mail\NewOrderReceived;
use App\Mail\NewReservationReceived;
use App\Mail\OrderCancelled;
use App\Mail\OrderConfirmation;
use App\Mail\OrderOutForDelivery;
use App\Mail\OrderReadyForPickup;
use App\Mail\ReservationCancelled;
use App\Mail\ReservationConfirmation;
use App\Mail\ReservationDeclined;
use App\Mail\ReservationRequested;
use App\Mail\TestMail;
use Database\Factories\MailLogFactory;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\MassPrunable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\MorphTo;

/**
 * One email the site sent or failed to send. The text of the mail is left out on purpose: it can hold
 * links that give access, such as a password reset or the confirm button of a reservation.
 */
#[Fillable(['status', 'type', 'recipient', 'subject', 'related_type', 'related_id', 'error'])]
class MailLog extends Model
{
    /** @use HasFactory<MailLogFactory> */
    use HasFactory, MassPrunable;

    public const UPDATED_AT = null;

    /** The log holds email addresses of guests, so it is not kept longer than needed. */
    public const MONTHS_KEPT = 12;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => MailStatus::class,
            'created_at' => 'datetime',
        ];
    }

    /**
     * The mails that `model:prune` deletes every night.
     *
     * @return Builder<static>
     */
    public function prunable(): Builder
    {
        return static::query()->where('created_at', '<', now()->subMonths(self::MONTHS_KEPT));
    }

    /**
     * The order or reservation the mail is about.
     *
     * @return MorphTo<Model, $this>
     */
    public function related(): MorphTo
    {
        return $this->morphTo();
    }

    /**
     * The kinds of mail the site sends, as the restaurant reads them.
     *
     * @return array<class-string, string>
     */
    public static function types(): array
    {
        return [
            OrderConfirmation::class => __('Order confirmation'),
            NewOrderReceived::class => __('New order (restaurant)'),
            OrderReadyForPickup::class => __('Order ready for pickup'),
            OrderOutForDelivery::class => __('Order on its way'),
            OrderCancelled::class => __('Order cancelled'),
            ReservationRequested::class => __('Reservation request received'),
            ReservationConfirmation::class => __('Reservation confirmed'),
            ReservationDeclined::class => __('Reservation declined'),
            ReservationCancelled::class => __('Reservation cancelled'),
            NewReservationReceived::class => __('New reservation (restaurant)'),
            ResetPassword::class => __('Password reset'),
            TestMail::class => __('Test mail'),
        ];
    }

    public function typeLabel(): string
    {
        return self::types()[$this->type] ?? class_basename($this->type);
    }
}
