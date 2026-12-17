<?php

namespace App\Models;

use App\Enums\FulfilmentType;
use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentProvider;
use App\Enums\PaymentStatus;
use App\Observers\OrderObserver;
use App\Services\ShopSettings;
use Database\Factories\OrderFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\ObservedBy;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUlids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

#[ObservedBy(OrderObserver::class)]
#[Fillable([
    'number', 'user_id', 'status', 'payment_status', 'payment_method', 'fulfilment_type', 'time_slot_id', 'slot_date', 'slot_time', 'capacity_weight',
    'customer_name', 'customer_email', 'customer_phone', 'street', 'house_number', 'postal_code', 'city',
    'delivery_zone_id', 'notes', 'subtotal', 'delivery_cost', 'tip', 'total', 'vat_total', 'mollie_payment_id',
    'paynl_order_id',
    'paid_at', 'completed_at', 'internal_notes', 'cancellation_reason',
])]
class Order extends Model
{
    /** @use HasFactory<OrderFactory> */
    use HasFactory, HasUlids;

    /**
     * Matches the column default, so an order that is not saved yet also has a payment method.
     *
     * @var array<string, mixed>
     */
    protected $attributes = [
        'payment_method' => 'online',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'status' => OrderStatus::class,
            'payment_status' => PaymentStatus::class,
            'payment_method' => PaymentMethod::class,
            'fulfilment_type' => FulfilmentType::class,
            'slot_date' => 'date',
            'capacity_weight' => 'integer',
            'subtotal' => 'integer',
            'delivery_cost' => 'integer',
            'tip' => 'integer',
            'total' => 'integer',
            'vat_total' => 'integer',
            'paid_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    /**
     * The public ulid is used in customer-facing URLs so order ids cannot be guessed.
     *
     * @return list<string>
     */
    public function uniqueIds(): array
    {
        return ['ulid'];
    }

    public function getRouteKeyName(): string
    {
        return 'ulid';
    }

    /**
     * @return HasMany<OrderItem, $this>
     */
    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<TimeSlot, $this>
     */
    public function timeSlot(): BelongsTo
    {
        return $this->belongsTo(TimeSlot::class);
    }

    /**
     * @return BelongsTo<DeliveryZone, $this>
     */
    public function deliveryZone(): BelongsTo
    {
        return $this->belongsTo(DeliveryZone::class);
    }

    /**
     * Orders that take up room in their slot: paid, or awaiting a payment that started recently.
     * A failed, expired or abandoned payment gives the room back.
     *
     * @param  Builder<Order>  $query
     */
    public function scopeHoldingCapacity(Builder $query): void
    {
        $holdStartedAfter = now()->subMinutes(app(ShopSettings::class)->paymentHoldMinutes());

        $query->where('status', '!=', OrderStatus::Cancelled)
            ->where(fn (Builder $query) => $query
                ->whereIn('payment_status', PaymentStatus::confirmed())
                ->orWhere(fn (Builder $query) => $query
                    ->where('payment_status', PaymentStatus::Open)
                    ->where('created_at', '>=', $holdStartedAfter)));
    }

    public function isPaid(): bool
    {
        return $this->payment_status === PaymentStatus::Paid;
    }

    /**
     * Paid online, or placed to pay on handover: either way the kitchen makes it.
     */
    public function isConfirmed(): bool
    {
        return in_array($this->payment_status, PaymentStatus::confirmed(), true);
    }

    /**
     * Still to be paid in cash or by card when the order is picked up or delivered.
     */
    public function isToBePaidOnHandover(): bool
    {
        return $this->payment_status === PaymentStatus::PayOnHandover;
    }

    public function paymentMethodLabel(): string
    {
        return $this->payment_method->labelFor($this->fulfilment_type);
    }

    /**
     * @param  Builder<Order>  $query
     */
    public function scopeConfirmed(Builder $query): void
    {
        $query->whereIn('payment_status', PaymentStatus::confirmed());
    }

    /**
     * The provider that holds this order's payment, or null when no online payment was started.
     */
    public function paymentProvider(): ?PaymentProvider
    {
        return match (true) {
            $this->paynl_order_id !== null => PaymentProvider::PayNl,
            $this->mollie_payment_id !== null => PaymentProvider::Mollie,
            default => null,
        };
    }

    public function isDelivery(): bool
    {
        return $this->fulfilment_type === FulfilmentType::Delivery;
    }

    public function slotStartsAt(): Carbon
    {
        return $this->slot_date->copy()->setTimeFromTimeString($this->slot_time);
    }

    /**
     * Hours after the slot start that the link in the confirmation mail keeps working.
     */
    public const int TRACKING_LINK_HOURS_AFTER_SLOT = 24;

    /**
     * Signed link to follow the order without an account. It expires a day after the slot, so an old mail no longer opens it.
     */
    public function trackingUrl(): string
    {
        return URL::temporarySignedRoute('orders.show', $this->slotStartsAt()->addHours(self::TRACKING_LINK_HOURS_AFTER_SLOT), $this);
    }

    /**
     * e.g. "Friday 12 December, 18:30".
     */
    public function slotLabel(): string
    {
        return $this->slotStartsAt()->translatedFormat('l j F, H:i');
    }

    public function deliveryAddress(): string
    {
        return trim("{$this->street} {$this->house_number}, {$this->postal_code} {$this->city}", ' ,');
    }

    protected static function booted(): void
    {
        static::created(function (Order $order): void {
            if ($order->number === null) {
                $order->forceFill(['number' => now()->format('Y').str_pad((string) $order->id, 5, '0', STR_PAD_LEFT)])->saveQuietly();
            }
        });
    }

    /**
     * @return MorphMany<ActivityLog, $this>
     */
    public function activityLogs(): MorphMany
    {
        return $this->morphMany(ActivityLog::class, 'subject')->latest('id');
    }

    /**
     * The emails sent about this order.
     *
     * @return MorphMany<MailLog, $this>
     */
    public function mailLogs(): MorphMany
    {
        return $this->morphMany(MailLog::class, 'related')->latest('id');
    }
}
