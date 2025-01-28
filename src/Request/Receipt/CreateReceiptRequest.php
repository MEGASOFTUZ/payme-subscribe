<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Data;

class CreateReceiptRequest extends Data
{
    public function __construct(
        public readonly int $amount,
        public readonly ReceiptAccount $account,
    )
    {
    }
}
