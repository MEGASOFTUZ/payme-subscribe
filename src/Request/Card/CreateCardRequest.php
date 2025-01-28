<?php

namespace Megago\PaymeSubscribe\Request\Card;

use Megago\PaymeSubscribe\Dto\Card;
use Spatie\LaravelData\Data;

class CreateCardRequest extends Data
{
    public function __construct(
        public Card $card,
        public bool $save = false,
    )
    {
    }
}
