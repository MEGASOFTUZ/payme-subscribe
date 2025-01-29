<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class Merchant extends Data
{
    public function __construct(
        #[MapInputName('_id')]
        public readonly ?string $id = null,
        public readonly ?string $name = null,
        public readonly ?string $organization = null,
        public readonly ?string $address = null,
        #[MapInputName('business_id')]
        public readonly ?string $businessId = null,
        public readonly ?Epos   $epos = null,
        public readonly ?string $restrictions = null,
        public readonly ?int    $date = null,
        public readonly ?string $logo = null,
        public readonly ?string $type = null,
        public readonly ?string $terms = null,
    )
    {
    }
}
