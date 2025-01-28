<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Data;

class ReceiptCheckResponse extends Data
{
    public function __construct(
        public bool $state,
    )
    {
    }

    public function isOk(): bool
    {
        return $this->state !== null;
    }
}
