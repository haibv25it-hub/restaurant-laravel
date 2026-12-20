<?php

namespace App\Enums;

enum TableStatus: string
{
    case Available = 'available';
    case Occupied = 'occupied';
    case Reserved = 'reserved';
    case Maintenance = 'maintenance';

    public function label(): string
    {
        return match ($this) {
            self::Available => 'Trống',
            self::Occupied => 'Đang phục vụ',
            self::Reserved => 'Đã đặt trước',
            self::Maintenance => 'Bảo trì',
        };
    }
}