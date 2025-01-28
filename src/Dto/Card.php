<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Data;

class Card extends Data
{
    public function __construct(
        public string $number,
        public string $expire,
    )
    {
    }
}
