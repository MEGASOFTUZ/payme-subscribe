<?php

namespace Megago\PaymeSubscribe\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Megago\PaymeSubscribe\Dto\Card;
use Megago\PaymeSubscribe\Exceptions\PaymeException;
use Megago\PaymeSubscribe\Request\Card\CreateCardRequest;
use Megago\PaymeSubscribe\Response\Card\CardResponse;
use Megago\PaymeSubscribe\Response\Card\GetVerifyCodeResponse;

class CardService extends BaseService
{
    /**
     * @param CreateCardRequest|string $number
     * @param string $expire
     * @param bool $save
     * @return CardResponse
     * @throws ConnectionException
     * @throws RequestException
     * @throws PaymeException
     */
    public function create(CreateCardRequest|string $number, string $expire, bool $save = false): CardResponse
    {
        if (!$number instanceof CreateCardRequest) {
            $number = new CreateCardRequest(new Card($number, $expire), $save);
        }

        $response = $this->sendRequest('cards.create', $number->toArray());
        $response['card']['_req_id'] = $response['_req_id'];
        return CardResponse::from($response['card']);
    }

    /**
     * @param string $token
     * @return GetVerifyCodeResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function verifyCode(string $token): GetVerifyCodeResponse
    {
        $response = $this->sendRequest('cards.get_verify_code', compact('token'));

        return GetVerifyCodeResponse::from($response);
    }

    /**
     * @param string $token
     * @param string $code
     * @return CardResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function verify(string $token, string $code): CardResponse
    {
        $response = $this->sendRequest('cards.verify', compact('token', 'code'));
        $response['card']['_req_id'] = $response['_req_id'];
        return CardResponse::from($response['card']);
    }

    /**
     * @param string $token
     * @return CardResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function check(string $token): CardResponse
    {
        $response = $this->sendRequest('cards.check', compact('token'));
        $response['card']['_req_id'] = $response['_req_id'];
        return CardResponse::from($response['card']);
    }
}
