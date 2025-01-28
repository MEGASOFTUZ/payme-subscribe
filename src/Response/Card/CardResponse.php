<?php

namespace Megago\PaymeSubscribe\Response\Card;

use Megago\PaymeSubscribe\Dto\Card;
use Spatie\LaravelData\Data;

class CardResponse extends Data
{
    public function __construct(
        public Card $card,
        public string $token,
        public bool $recurrent,
        public bool $verify,
    )
    {
    }
}
