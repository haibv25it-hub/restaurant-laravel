<?php

namespace App\Enums;

enum ReservationStatus: string
{
    case Pending = 'pending';
    case Confirmed = 'confirmed';
    case Completed = 'completed';
    case Cancelled = 'cancelled';
    case Rejected = 'rejected';

    public function label(): string
    {
        return match ($this) {
            self::Pending => 'Chờ duyệt',
            self::Confirmed => 'Đã xác nhận',
            self::Completed => 'Hoàn thành',
            self::Cancelled => 'Đã hủy',
            self::Rejected => 'Từ chối',
        };
    }
}