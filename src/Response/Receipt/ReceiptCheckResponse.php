<?php

namespace Megago\PaymeSubscribe\Response\Receipt;

use Megago\PaymeSubscribe\Enum\ReceiptState;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;

class ReceiptCheckResponse extends Data
{
    public function __construct(
        #[WithCast(EnumCast::class)]
        public ReceiptState    $state,
        #[MapInputName('_req_id')]
        public string $_internalReqId,
    )
    {
    }
}
