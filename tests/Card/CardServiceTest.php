<?php

namespace Megago\PaymeSubscribe\Tests\Card;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Megago\PaymeSubscribe\Dto\Card;
use Megago\PaymeSubscribe\Services\CardService;
beforeEach(function () {
    Http::fake([
        'http://localhost/payme*' => function (Request $request) {
            if ($request->data()['method'] === 'cards.create') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":1212,"result":{"card":{"number":"986020******5138","expire":"03/29","token":"test","recurrent":false,"verify":false,"type":""}}}', true));
            }

            if ($request->data()['method'] === 'cards.get_verify_code') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":123,"result":{"sent":true,"phone":"99890*****31","wait":60000}}', true));
            }

            if ($request->data()['method'] === 'cards.verify') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":123,"result":{"sent":true,"phone":"99890*****31","wait":60000}}', true));
            }
        }
    ]);
});

it('card create test', function () {

    $cardService = new CardService(Http::baseUrl('http://localhost/payme'));
    $result = $cardService->create('1', '1', true);
    expect($result->verify)->toBeFalse()
        ->and($result->recurrent)->toBeFalse()
        ->and($result->card)->toBeInstanceOf(Card::class)
        ->and($result->card->number)->toBe('986020******5138')
        ->and($result->card->expire)->toBe('03/29')
        ->and($result->token)->toBe('test')
        ->and($result->_internalReqId)->toBeString();
});

it('card send sms test', function () {
    $cardService = new CardService(Http::baseUrl('http://localhost/payme'));
    $result = $cardService->verifyCode('token');
    expect($result->isOk())->toBeTrue()
        ->and($result->phone)->toBe('99890*****31')
        ->and($result->sent)->toBeTrue()
        ->and($result->wait)->toBe(60000);
});


//it('card verify sms test', function () {
//    $cardService = new CardService(Http::baseUrl('http://localhost/payme'));
//    $result = $cardService->verify('token', '111111');
//    expect($result->verify)->toBeFalse()
//        ->and($result->recurrent)->toBeFalse()
//        ->and($result->card)->toBeInstanceOf(Card::class)
//        ->and($result->card->number)->toBe('986020******5138')
//        ->and($result->card->expire)->toBe('03/29')
//        ->and($result->token)->toBe('test')
//        ->and($result->_internalReqId)->toBeString();
//});
