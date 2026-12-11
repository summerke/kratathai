<?php

namespace App\Enums;

use Filament\Support\Contracts\HasLabel;

/**
 * The 14 allergens EU law (Regulation 1169/2011) requires restaurants to declare.
 */
enum Allergen: string implements HasLabel
{
    case Gluten = 'gluten';
    case Crustaceans = 'crustaceans';
    case Eggs = 'eggs';
    case Fish = 'fish';
    case Peanuts = 'peanuts';
    case Soy = 'soy';
    case Milk = 'milk';
    case Nuts = 'nuts';
    case Celery = 'celery';
    case Mustard = 'mustard';
    case Sesame = 'sesame';
    case Sulphites = 'sulphites';
    case Lupin = 'lupin';
    case Molluscs = 'molluscs';

    public function getLabel(): string
    {
        return match ($this) {
            self::Gluten => __('Gluten'),
            self::Crustaceans => __('Crustaceans'),
            self::Eggs => __('Eggs'),
            self::Fish => __('Fish'),
            self::Peanuts => __('Peanuts'),
            self::Soy => __('Soy'),
            self::Milk => __('Milk'),
            self::Nuts => __('Nuts'),
            self::Celery => __('Celery'),
            self::Mustard => __('Mustard'),
            self::Sesame => __('Sesame'),
            self::Sulphites => __('Sulphites'),
            self::Lupin => __('Lupin'),
            self::Molluscs => __('Molluscs'),
        };
    }
}
