<?php

namespace Megago\PaymeSubscribe\Response\Card;

use Spatie\LaravelData\Data;

class CardRemoveResponse extends Data
{
    public function __construct(
        public readonly bool $success,
    )
    {
    }
}
