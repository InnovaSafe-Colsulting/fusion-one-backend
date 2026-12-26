<?php

namespace App\Enums;

enum KitchenOrderStatus: string
{
    case RECEIVED  = 'received';
    case STARTED   = 'started';
    case READY     = 'ready';
    case DELIVERED = 'delivered';

    public function label(): string
    {
        return match($this) {
            self::RECEIVED  => 'Recibido',
            self::STARTED   => 'En preparación',
            self::READY     => 'Listo',
            self::DELIVERED => 'Entregado',
        };
    }
}
