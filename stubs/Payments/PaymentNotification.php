<?php

namespace App\Payments;

final class PaymentNotification
{
    public function __construct(
        public readonly int $invoiceId,
        public readonly string $amount,
        public readonly string $currency,
        public readonly string $reference,
        public readonly string $fees = '0',
        public readonly ?string $eventId = null,
        public readonly array $metadata = [],
    ) {}
}
