<?php

namespace App\Models;

use Database\Factories\DeliveryZoneFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * Area the restaurant delivers to, defined by postal codes: "5711", "5711-5715" or a full "5721AB".
 */
#[Fillable(['name', 'postal_codes', 'minimum_order', 'delivery_cost', 'free_delivery_from', 'is_active', 'sort_order'])]
class DeliveryZone extends Model
{
    /** @use HasFactory<DeliveryZoneFactory> */
    use HasFactory;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'minimum_order' => 'integer',
            'delivery_cost' => 'integer',
            'free_delivery_from' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public static function normalizePostalCode(string $postalCode): string
    {
        return strtoupper((string) preg_replace('/\s+/', '', $postalCode));
    }

    public static function isValidPostalCode(string $postalCode): bool
    {
        return (bool) preg_match('/^[1-9][0-9]{3}[A-Z]{2}$/', self::normalizePostalCode($postalCode));
    }

    /**
     * The first active zone that covers this postal code, or null when there is no delivery there.
     */
    public static function forPostalCode(string $postalCode): ?self
    {
        return self::query()
            ->where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get()
            ->first(fn (DeliveryZone $zone): bool => $zone->covers($postalCode));
    }

    public function covers(string $postalCode): bool
    {
        $postalCode = self::normalizePostalCode($postalCode);
        $digits = (int) substr($postalCode, 0, 4);

        foreach (preg_split('/[\s,;]+/', strtoupper($this->postal_codes), -1, PREG_SPLIT_NO_EMPTY) ?: [] as $entry) {
            if (preg_match('/^(\d{4})-(\d{4})$/', $entry, $range)) {
                if ($digits >= (int) $range[1] && $digits <= (int) $range[2]) {
                    return true;
                }

                continue;
            }

            if (preg_match('/^\d{4}$/', $entry) && (int) $entry === $digits) {
                return true;
            }

            if ($entry === $postalCode) {
                return true;
            }
        }

        return false;
    }

    public function deliveryCostFor(int $subtotal): int
    {
        if ($this->free_delivery_from !== null && $subtotal >= $this->free_delivery_from) {
            return 0;
        }

        return $this->delivery_cost;
    }
}
