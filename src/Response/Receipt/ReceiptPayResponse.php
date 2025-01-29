<?php

namespace Megago\PaymeSubscribe\Response\Receipt;


use Megago\PaymeSubscribe\Dto\AccountItem;
use Megago\PaymeSubscribe\Dto\Card;
use Megago\PaymeSubscribe\Dto\Category;
use Megago\PaymeSubscribe\Dto\Merchant;
use Megago\PaymeSubscribe\Dto\Meta;
use Megago\PaymeSubscribe\Dto\Payer;
use Megago\PaymeSubscribe\Enum\ReceiptState;
use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Attributes\WithCast;
use Spatie\LaravelData\Casts\EnumCast;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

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
        #[WithCast(EnumCast::class)]
        public ReceiptState     $state,
        public int     $type,
        public bool    $external,
        public int     $operation,
        public int     $amount,
        public int     $currency,
        public int     $commission,
        public Merchant   $merchant,
        #[MapInputName('processing_id')]
        public int     $processingId,
        public Card   $card,
        public ?Payer   $payer = null,
        #[MapInputName('cashback_receipt')]
        public mixed   $cashbackReceipt = null,
        #[DataCollectionOf(AccountItem::class)]
        public ?DataCollection   $account = null,
        public ?Meta  $meta = null,
        public mixed  $creator = null,
        public ?Category  $category = null,
        public mixed  $error = null,
        public ?string $description = '',
        public mixed  $detail = null,
        #[MapInputName('_req_id')]
        public string $_internalReqId = '',

    )
    {
    }

    public function isOk(): bool
    {
        return in_array($this->state, [ReceiptState::CREATE_TRANSACTION_MERCHANT, ReceiptState::WITHDRAWING_MONEY_FROM_CARD, ReceiptState::PAID]);
    }

}
