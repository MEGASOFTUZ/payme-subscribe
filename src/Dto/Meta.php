<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class Meta extends Data
{
        public function __construct(
            public readonly ?string $source = null,
            public readonly ?string $owner = null,
            public readonly ?string $host = null,
            #[MapInputName('source_cancel')]
            public readonly ?string $sourceCancel = null,
        )
        {
        }
}
