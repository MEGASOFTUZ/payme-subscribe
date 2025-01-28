<?php

namespace Megago\PaymeSubscribe;

use Illuminate\Http\Client\PendingRequest;
use Illuminate\Support\Facades\Http;
use Megago\PaymeSubscribe\Exceptions\PaymeException;
use Megago\PaymeSubscribe\Services\CardService;
use Megago\PaymeSubscribe\Services\ReceiptService;

class PaymeSubscribe
{

    private PendingRequest $client;

    /**
     * @throws PaymeException
     */
    public function __construct()
    {
        try {
            $config = config('payme-subscribe');
            $proxy_url = $this->config['proxy_url'] ?? (($config['proxy_proto'] ?? '') . '://' . ($config['proxy_host'] ?? '') . ':' . ($config['proxy_port'] ?? '')) ?? '';
            $options = is_string($proxy_url) && str_contains($proxy_url, '://') && strlen($proxy_url) > 12 ? ['proxy' => $proxy_url] : [];

            $this->client = Http::baseUrl($config['base_url'])
                ->withHeaders(['x-requested-with' => $config['request_from'] ?? 'Merchant Gateway', 'x-auth' => $config['merchant_id']. ':' . $config['key']])
                ->asJson()->withOptions($options);

        } catch (\Throwable) {
            throw new PaymeException('Payme config not found', -1024);
        }
    }

    public function card(): CardService
    {
        return new CardService($this->client);
    }

    public function receipt(): ReceiptService
    {
        return new ReceiptService($this->client);
    }
}
