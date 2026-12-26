<?php

namespace App\Enums;

enum OrderStatus: string
{
    case OPEN        = 'open';
    case IN_PROGRESS = 'in_progress';
    case READY       = 'ready';
    case CLOSED      = 'closed';
    case CANCELLED   = 'cancelled';

    public function label(): string
    {
        return match($this) {
            self::OPEN        => 'Abierta',
            self::IN_PROGRESS => 'En preparación',
            self::READY       => 'Lista para entregar',
            self::CLOSED      => 'Cerrada',
            self::CANCELLED   => 'Cancelada',
        };
    }
}
