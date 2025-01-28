<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Attributes\DataCollectionOf;
use Spatie\LaravelData\Data;
use Spatie\LaravelData\DataCollection;

class ReceiptSetFiscalDataRequest extends Data
{
    public function __construct(
        public string         $id,
        #[DataCollectionOf(FiscalData::class)]
        public DataCollection $fiscal_data,
    )
    {
    }
}
