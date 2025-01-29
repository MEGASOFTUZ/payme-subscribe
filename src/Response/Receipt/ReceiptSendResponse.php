<?php

namespace Megago\PaymeSubscribe\Response\Receipt;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ReceiptSendResponse extends Data
{

    public function __construct(
        public bool $success,
        #[MapInputName('_req_id')]
        public string $_internalReqId,
    )
    {
    }

    public function isOk(): bool
    {
        return $this->success;
    }
}
