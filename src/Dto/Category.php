<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class Category extends Data
{
    public function __construct(
        #[MapInputName('_id')]
        public readonly ?string $id,
        public readonly ?string $title,
        public readonly ?string $color,
        public readonly ?int $sort,
        public readonly ?int $operation,
        public readonly ?bool $indoor,
        public readonly ?array $mcc,
        public readonly ?string $icon,
    )
    {
    }
}
