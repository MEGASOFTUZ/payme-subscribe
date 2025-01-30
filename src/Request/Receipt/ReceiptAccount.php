<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;

class ReceiptAccount extends Data
{
        public function __construct(
            #[MapOutputName('contract_number')]
            public readonly string $contractNumber,
            #[MapOutputName('phone_number')]
            public readonly string $phone,
            #[MapOutputName('order_id')]
            public readonly int $orderId,
        )
        {
        }
}
