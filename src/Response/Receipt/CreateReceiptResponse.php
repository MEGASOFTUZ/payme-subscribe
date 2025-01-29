<?php

namespace Megago\PaymeSubscribe\Response\Receipt;

use Megago\PaymeSubscribe\Dto\AccountItem;
use Megago\PaymeSubscribe\Dto\Category;
use Megago\PaymeSubscribe\Dto\Merchant;
use Megago\PaymeSubscribe\Dto\Meta;
use Megago\PaymeSubscribe\Enum\ReceiptState;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class CreateReceiptResponse extends Data
{
    public function __construct(
        #[MapInputName('_id')]
        public string          $id,
        #[MapInputName('create_time')]
        public int             $createTime,
        #[MapInputName('pay_time')]
        public int             $payTime,
        #[MapInputName('cancel_time')]
        public int             $cancelTime,
        #[WithCast(EnumCast::class)]
        public ReceiptState    $state,
        public int             $type,
        public bool            $external,
        public int             $operation,
        public int             $amount,
        public int             $currency,
        public int             $commission,
        public ?Merchant       $merchant = null,
        public ?Meta           $meta = null,
        public ?array          $card = null,
        public ?array          $creator = null,
        public ?array          $payer = null,
        public ?Category       $category = null,
        public ?string         $error = null,
        #[MapInputName('processing_id')]
        public ?string         $processingDd = null,
        public ?string         $description = '',
        public ?array          $detail = [],
        #[DataCollectionOf(AccountItem::class)]
        public ?DataCollection $account = null,
        #[MapInputName('_req_id')]
        public ?string         $_internalReqId = null,
    )
    {
    }

    public function isOk(): bool
    {
        return in_array($this->state, [ReceiptState::NEW, ReceiptState::CREATE_TRANSACTION_MERCHANT, ReceiptState::WITHDRAWING_MONEY_FROM_CARD, ReceiptState::PAID]);
    }
}
