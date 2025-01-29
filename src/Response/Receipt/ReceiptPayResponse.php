<?php

namespace Megago\PaymeSubscribe\Response\Receipt;


use Megago\PaymeSubscribe\Enum\ReceiptState;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class ReceiptPayResponse extends Data
{
    public function __construct(
        #[MapInputName('_id')]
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
        #[MapInputName('processing_id')]
        public int     $processingId,
        public array   $card,
        public array   $payer,
        public array   $account,
        public ?array  $meta,
        public ?array  $creator,
        public ?array  $category,
        public ?array  $error,
        public ?string $description,
        public ?array  $detail,
        #[MapInputName('_req_id')]
        public string $_internalReqId,

    )
    {
    }

    public function isOk(): bool
    {
        return $this->state === ReceiptState::PAID->value && $this->id !== null;
    }
}
