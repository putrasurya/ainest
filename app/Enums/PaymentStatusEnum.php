<?php

namespace App\Enums;

enum PaymentStatusEnum: string
{
    case Unpaid = 'unpaid';
    case Paid = 'paid';
    case Expired = 'expired';
    case Canceled = 'canceled';
    case Rejected = 'rejected';

    public function asString(): string
    {
        return match ($this) {
            self::Unpaid => 'unpaid',
            self::Paid => 'paid',
            self::Expired => 'expired',
            self::Canceled => 'canceled',
            self::Rejected => 'rejected',
            default => throw new \UnhandledMatchError('Enum of PaymentStatusEnum not match')
        };
    }
}
