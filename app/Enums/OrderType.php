<?php

namespace App\Enums;

enum OrderType: string
{
    case Delivery = 'delivery';
    case Pickup = 'pickup';
    case DineIn = 'dine_in';

    public function label(): string
    {
        return match ($this) {
            self::Delivery => 'Giao tận nơi',
            self::Pickup => 'Mang về',
            self::DineIn => 'Ăn tại bàn',
        };
    }
}