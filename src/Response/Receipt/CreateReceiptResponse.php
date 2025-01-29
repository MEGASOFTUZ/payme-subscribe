<?php

namespace Megago\PaymeSubscribe\Response\Receipt;

use Megago\PaymeSubscribe\Request\Receipt\ReceiptState;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class CreateReceiptResponse extends Data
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
        public array   $meta,
        public ?array  $card,
        public ?array  $creator,
        public ?array  $payer,
        public ?array  $category,
        public ?string $error,
        #[MapInputName('processing_id')]
        public ?string $processingDd,
        public string  $description = '',
        public ?array   $detail = [],
        public array   $account = [],
        #[MapInputName('_req_id')]
        public string $_internalReqId,
    )
    {
    }

    public function isOk(): bool
    {
        return $this->state === ReceiptState::NEW->value && $this->_id !== null;
    }
}
