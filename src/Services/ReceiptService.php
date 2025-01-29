<?php

namespace Megago\PaymeSubscribe\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Megago\PaymeSubscribe\Exceptions\PaymeException;
use Megago\PaymeSubscribe\Request\Receipt\CreateReceiptRequest;
use Megago\PaymeSubscribe\Request\Receipt\ReceiptSetFiscalDataRequest;
use Megago\PaymeSubscribe\Response\Receipt\CreateReceiptResponse;
use Megago\PaymeSubscribe\Response\Receipt\ReceiptCancelResponse;
use Megago\PaymeSubscribe\Response\Receipt\ReceiptCheckResponse;
use Megago\PaymeSubscribe\Response\Receipt\ReceiptGetResponse;
use Megago\PaymeSubscribe\Response\Receipt\ReceiptPayResponse;
use Megago\PaymeSubscribe\Response\Receipt\ReceiptSendResponse;

class ReceiptService extends BaseService
{
    /**
     * @param CreateReceiptRequest $dto
     * @return CreateReceiptResponse
     * @throws ConnectionException
     * @throws RequestException
     * @throws PaymeException
     */
    public function create(CreateReceiptRequest $dto): CreateReceiptResponse
    {
        $response = $this->sendRequest('receipts.create', $dto->toArray());
        return CreateReceiptResponse::from([...$response['receipt'], '_internalReqId' => $response['_req_id']]);
    }

    /**
     * @param string $id
     * @param string $token
     * @param array|null $payer
     * @return ReceiptPayResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function pay(string $id, string $token, array $payer = null): ReceiptPayResponse
    {
        $response = $this->sendRequest('receipts.pay', compact('id', 'token', 'payer'));
        return ReceiptPayResponse::from([...$response['receipt'], '_internalReqId' => $response['_req_id']]);
    }

    /**
     * @param string $id
     * @param string $phone
     * @return ReceiptSendResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function send(string $id, string $phone): ReceiptSendResponse
    {
        $request = $this->sendRequest('receipts.send', compact('id', 'phone'));
        return ReceiptSendResponse::from($request);
    }

    /**
     * @param string $id
     * @return ReceiptCancelResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function cancel(string $id): ReceiptCancelResponse
    {
        $request = $this->sendRequest('receipts.cancel', compact('id'));
        return ReceiptCancelResponse::from([...$request['receipt'], '_internalReqId' => $request['_req_id']]);
    }

    /**
     * @param string $id
     * @return ReceiptCheckResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function check(string $id): ReceiptCheckResponse
    {
        $request = $this->sendRequest('receipts.check', compact('id'));
        return ReceiptCheckResponse::from($request);
    }

    /**
     * @param string $id
     * @return ReceiptGetResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function get(string $id): ReceiptGetResponse
    {
        $request = $this->sendRequest('receipts.get', compact('id'));
        return ReceiptGetResponse::from($request['receipt']);
    }

    /**
     * @param ReceiptSetFiscalDataRequest $dto
     * @return ReceiptSendResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function setFiscalData(ReceiptSetFiscalDataRequest $dto): ReceiptSendResponse
    {
        $response = $this->sendRequest('receipts.set_fiscal_data', $dto->toArray());
        return ReceiptSendResponse::from($response);
    }
}
