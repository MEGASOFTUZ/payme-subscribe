<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Data;

class AccountItem extends Data
{
    public function __construct(
        public readonly ?string $name = null,
        public readonly ?string $title = null,
        public readonly ?string $value = null,
        public readonly ?bool $main = null,
    )
    {
    }
}
