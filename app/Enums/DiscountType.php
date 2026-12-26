<?php

namespace App\Enums;

enum DiscountType: string
{
    case PERCENTAGE   = 'percentage';
    case FIXED        = 'fixed';
    case TWO_FOR_ONE  = '2x1';
    case FREE_PRODUCT = 'free_product';

    public function label(): string
    {
        return match($this) {
            self::PERCENTAGE   => '% Porcentaje',
            self::FIXED        => '$ Monto fijo',
            self::TWO_FOR_ONE  => '2×1',
            self::FREE_PRODUCT => 'Producto gratis',
        };
    }
}
