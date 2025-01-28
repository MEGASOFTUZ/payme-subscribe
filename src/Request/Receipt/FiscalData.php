<?php

namespace Megago\PaymeSubscribe\Request\Receipt;

use Spatie\LaravelData\Attributes\MapOutputName;
use Spatie\LaravelData\Data;

class FiscalData extends Data
{
    public function __construct(
        #[MapOutputName('status_code')]
        public int    $statusCode,
        public string $message,
        #[MapOutputName('terminal_id')]
        public string $terminalId,
        #[MapOutputName('receipt_id')]
        public string $receiptId,
        public string $date,
        #[MapOutputName('fiscal_sign')]
        public string $fiscalSign,
        #[MapOutputName('qr_code_url')]
        public string $qrCodeUrl,
    )
    {
    }
}
