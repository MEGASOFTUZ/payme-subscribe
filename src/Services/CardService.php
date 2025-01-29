<?php

namespace Megago\PaymeSubscribe\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Megago\PaymeSubscribe\Dto\Card;
use Megago\PaymeSubscribe\Exceptions\PaymeException;
use Megago\PaymeSubscribe\Request\Card\CreateCardRequest;
use Megago\PaymeSubscribe\Response\Card\CardRemoveResponse;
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
        return CardResponse::from([
            'card' => Card::from([
                'number' => $response['card']['number'],
                'expire' => $response['card']['expire']
            ]),
            ...$response['card'],
            ...$response,
        ]);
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
        return CardResponse::from([
            'card' => Card::from([
                'number' => $response['card']['number'],
                'expire' => $response['card']['expire']
            ]),
            ...$response['card'],
            ...$response,
        ]);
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
        return CardResponse::from([
            'card' => Card::from([
                'number' => $response['card']['number'],
                'expire' => $response['card']['expire']
            ]),
            ...$response['card'],
            ...$response,
        ]);
    }

    /**
     * @param string $token
     * @return CardRemoveResponse
     * @throws ConnectionException
     * @throws PaymeException
     * @throws RequestException
     */
    public function remove(string $token): CardRemoveResponse
    {
        $response = $this->sendRequest('cards.remove', compact('token'));
        return CardRemoveResponse::from($response);
    }
}
