<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Data;

class Payer extends Data
{
    public function __construct(
        public readonly ?string $phone = null
    )
    {
    }
}
