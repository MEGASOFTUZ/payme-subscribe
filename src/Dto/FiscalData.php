<?php

namespace Megago\PaymeSubscribe\Dto;

use Spatie\LaravelData\Attributes\MapInputName;
use Spatie\LaravelData\Data;

class FiscalData extends Data
{
    public function __construct(
        #[MapInputName('status_code')]
        public int    $statusCode,
        public string $message,
        #[MapInputName('terminal_id')]
        public string $terminalId,
        #[MapInputName('receipt_id')]
        public string $receiptId,
        public string $date,
        #[MapInputName('fiscal_sign')]
        public string $fiscalSign,
        #[MapInputName('qr_code_url')]
        public string $qrCodeUrl,
        #[MapInputName('processed_date')]
        public int $processedDate,
        public int $type,
        #[MapInputName('cancellation_result')]
        public ?FiscalData $cancellationResult,
    )
    {
    }
}
