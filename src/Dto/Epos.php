<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Data;

class Epos extends Data
{
    public function __construct(
        public readonly ?string $merchantId = null,
        public readonly ?string $terminalId = null,
    )
    {
    }
}
