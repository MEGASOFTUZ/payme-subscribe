<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Data;

class ReceiptSendResponse extends Data
{

    public function __construct(
        public bool $success,
    )
    {
    }

    public function isOk(): bool
    {
        return $this->success;
    }
}
