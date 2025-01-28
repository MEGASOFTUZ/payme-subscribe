<?php

namespace Megago\PaymeSubscribe\Response\Card;

use Spatie\LaravelData\Data;

class GetVerifyCodeResponse extends Data
{
    public function __construct(
        public bool   $sent,
        public string $phone,
        public int    $wait
    )
    {
    }

    public function isOk(): bool
    {
        return $this->sent;
    }
}
