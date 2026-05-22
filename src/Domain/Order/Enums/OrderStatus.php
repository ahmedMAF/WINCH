<?php

namespace Domain\Order\Enums;

enum OrderStatus: string
{
    case Pending    = 'pending';
    case Assigned   = 'assigned';
    case InProgress = 'in_progress';
    case Completed  = 'completed';
    case Cancelled  = 'cancelled';

    public function isPending(): bool
    {
        return $this === self::Pending;
    }

    public function isActive(): bool
    {
        return in_array($this, [self::Pending, self::Assigned, self::InProgress], true);
    }

    public function label(): string
    {
        return match ($this) {
            self::Pending    => 'Pending',
            self::Assigned   => 'Assigned',
            self::InProgress => 'In Progress',
            self::Completed  => 'Completed',
            self::Cancelled  => 'Cancelled',
        };
    }
}
