<?php

namespace Megago\PaymeSubscribe\Response\Receipt;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ReceiptGetResponse extends Data
{
    public function __construct(
        #[MapInputName('id')]
        public string  $id,
        #[MapInputName('create_time')]
        public int     $createTime,
        #[MapInputName('pay_time')]
        public int     $payTime,
        #[MapInputName('cancel_time')]
        public int     $cancelTime,
        public int     $state,
        public int     $type,
        public bool    $external,
        public int     $operation,
        public int     $amount,
        public int     $currency,
        public int     $commission,
        public array   $merchant,
        public ?string $meta,
        public ?array  $card,
        public ?string $category,
        public ?string $error,
        #[MapInputName('processing_id')]
        public ?string $processingId,
        public ?string $description,
        public ?array  $detail,
        public array   $account,
        #[MapInputName('_req_id')]
        public string $_internalReqId,

    )
    {
    }

    public function isOk(): bool
    {
        return $this->state !== null && $this->id !== null;
    }
}
