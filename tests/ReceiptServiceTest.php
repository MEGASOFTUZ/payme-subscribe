<?php

namespace Megago\PaymeSubscribe\Tests;

use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Megago\PaymeSubscribe\Dto\Category;
use Megago\PaymeSubscribe\Dto\Epos;
use Megago\PaymeSubscribe\Dto\FiscalData;
use Megago\PaymeSubscribe\Dto\Merchant;
use Megago\PaymeSubscribe\Enum\ReceiptState;
use Megago\PaymeSubscribe\Request\Receipt\CreateReceiptRequest;
use Megago\PaymeSubscribe\Request\Receipt\ReceiptAccount;
use Megago\PaymeSubscribe\Services\ReceiptService;
use Spatie\LaravelData\DataCollection;

beforeEach(function () {
    Http::fake([
        'http://localhost/payme*' => function (Request $request) {
            if ($request->data()['method'] === 'receipts.create') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":"ecf0e1b6-c3f5-4f51-8f58-96bb7aef404f","result":{"receipt":{"_id":"679a4a3a4a9c797cc30b35c2","create_time":1738164794697,"pay_time":0,"cancel_time":0,"state":0,"type":1,"external":false,"operation":-1,"category":{"_id":"5af41703423cde1210b0208e","title":"услуги","color":"B193B2","sort":0,"operation":-1,"indoor":true,"mcc":{"visa":["0763","0780","1520","1740","1750","1761","1771","1799","2741","2791","5933","5935","5960","6010","6011","6012","6022","6023","6025","6026","6028","6050","6051","6211","6529","6530","6531","6532","6533","6534","6535","7012","7210","7211","7216","7217","7221","7251","7261","7273","7277","7278","7299","7311","7321","7322","7332","7338","7339","7342","7349","7361","7372","7375","7389","7392","7393","7395","7399","7534","7535","7538","7542","7549","8111","8734","8743","8911","8931","8999"]},"icon":"services"},"error":null,"description":"","detail":null,"amount":50000,"currency":860,"commission":0,"account":[{"name":"contract_number","title":"Номер договора","value":"998904325801","main":true},{"name":"phone_number","title":"Номер телефона","value":"998904325801","main":false},{"name":"order_id","title":"Номер заказа","value":"99","main":false},{"name":"commission","title":"Стоимость услуги","value":"0.00 сум"}],"card":null,"creator":null,"payer":null,"merchant":{"_id":"65f4409187d100894404b0be","name":"MegaGo","organization":"ООО «\"TOTMEGA\" MCHJ»","address":"","business_id":"65a0e0ee5c8188fb6e9298b4","epos":{"merchantId":"-","terminalId":"-"},"restrictions":null,"date":1710506129510,"logo":"https://cdn.paycom.uz/merchants/c16cb319da506e40affa30dc184d2da7e96c6795.png","type":"Прочие услуги","terms":null},"meta":{"source":"subscribe","owner":"65f4409187d100894404b0be","host":"dc0-payme-app4-172-17-9-165"},"processing_id":null}}}', true));
            }
            if ($request->data()['method'] === 'receipts.pay') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":"2574670f-7100-469f-9fe6-56dd2a949cf8","result":{"receipt":{"_id":"679a4a3a4a9c797cc30b35c2","create_time":1738166543047,"cashback_receipt":null,"pay_time":1738166543434,"cancel_time":0,"state":4,"type":1,"external":false,"operation":-1,"category":{"_id":"5af41703423cde1210b0208e","title":"услуги","color":"B193B2","sort":0,"operation":-1,"indoor":true,"mcc":{"visa":["0763","0780","1520","1740","1750","1761","1771","1799","2741","2791","5933","5935","5960","6010","6011","6012","6022","6023","6025","6026","6028","6050","6051","6211","6529","6530","6531","6532","6533","6534","6535","7012","7210","7211","7216","7217","7221","7251","7261","7273","7277","7278","7299","7311","7321","7322","7332","7338","7339","7342","7349","7361","7372","7375","7389","7392","7393","7395","7399","7534","7535","7538","7542","7549","8111","8734","8743","8911","8931","8999"]},"icon":"services"},"error":null,"description":"","detail":null,"amount":50000,"currency":860,"commission":0,"account":[{"name":"contract_number","title":"Номер договора","value":"998904325801","main":true},{"name":"phone_number","title":"Номер телефона","value":"998904325801","main":false},{"name":"order_id","title":"Номер заказа","value":"99","main":false},{"name":"xEntityTaxpayerID","title":"ИНН юр.лица","value":"309412564"},{"name":"commission","title":"Стоимость услуги","value":"0.00 сум"}],"card":{"number":"986020******5138","expire":"2803"},"creator":null,"payer":{"phone":"998904325801"},"merchant":{"_id":"65f4409187d100894404b0be","name":"MegaGo","organization":"ООО «\"TOTMEGA\" MCHJ»","address":"","business_id":"65a0e0ee5c8188fb6e9298b4","epos":{"merchantId":"011800492427503","terminalId":"35620620"},"restrictions":null,"date":1710506129510,"logo":"https://cdn.paycom.uz/merchants/c16cb319da506e40affa30dc184d2da7e96c6795.png","type":"Прочие услуги","terms":null},"meta":{"source":"subscribe","owner":"65f4409187d100894404b0be","host":"dc0-payme-app4-172-17-9-165"},"processing_id":1}}}', true));
            }
            if ($request->data()['method'] === 'receipts.cancel') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":"8c47da27-c57c-4ffb-8efc-85e9cd63d747","result":{"receipt":{"_id":"679a4a3a4a9c797cc30b35c2","create_time":1738166543047,"cashback_receipt":null,"pay_time":1738166543434,"cancel_time":0,"state":21,"type":1,"external":false,"operation":-1,"category":"5af41703423cde1210b0208e","error":null,"description":"","detail":null,"amount":50000,"currency":860,"commission":0,"account":[{"name":"contract_number","title":"Номер договора","value":"998904325801","main":true},{"name":"phone_number","title":"Номер телефона","value":"998904325801","main":false},{"name":"order_id","title":"Номер заказа","value":"99","main":false},{"name":"xEntityTaxpayerID","title":"ИНН юр.лица","value":"309412564"}],"card":{"number":"986020******5138","expire":"2803"},"creator":null,"payer":{"phone":"998904325801"},"merchant":{"_id":"65f4409187d100894404b0be","name":"MegaGo","organization":"ООО «\"TOTMEGA\" MCHJ»","address":"","business_id":"65a0e0ee5c8188fb6e9298b4","epos":{"merchantId":"011800492427503","terminalId":"35620620"},"restrictions":null,"date":1710506129510,"logo":"https://cdn.paycom.uz/merchants/c16cb319da506e40affa30dc184d2da7e96c6795.png","type":"Прочие услуги","terms":null},"meta":{"source":"subscribe","owner":"65f4409187d100894404b0be","host":"dc0-payme-app4-172-17-9-165","source_cancel":"subscribe"},"processing_id":null,"fiscal":{"receipt_id":905477379,"date":"20250129210223","fiscal_sign":"165191254044","message":"accepted","processed_date":1738166543857,"qr_code_url":"https://ofd.soliq.uz/epi?t=EP000000000356&r=905477379&c=20250129210223&s=165191254044","status_code":0,"terminal_id":"EP000000000356","type":0}}}}', true));
            }
            if ($request->data()['method'] === 'receipts.check') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":"c240603a-824b-452a-b1ac-0b38f0d9a2ff","result":{"state":50}}', true));
            }
            if ($request->data()['method'] === 'receipts.get') {
                return Http::response(json_decode('{"jsonrpc":"2.0","id":"d8f777c3-ad53-4d6d-82c8-103eaf73bb8b","result":{"receipt":{"_id":"679a4a3a4a9c797cc30b35c2","create_time":1738166543047,"cashback_receipt":null,"pay_time":1738166543434,"cancel_time":1738166588965,"state":50,"type":1,"external":false,"operation":-1,"category":{"_id":"5af41703423cde1210b0208e","title":"услуги","color":"B193B2","sort":0,"operation":-1,"indoor":true,"mcc":{"visa":["0763","0780","1520","1740","1750","1761","1771","1799","2741","2791","5933","5935","5960","6010","6011","6012","6022","6023","6025","6026","6028","6050","6051","6211","6529","6530","6531","6532","6533","6534","6535","7012","7210","7211","7216","7217","7221","7251","7261","7273","7277","7278","7299","7311","7321","7322","7332","7338","7339","7342","7349","7361","7372","7375","7389","7392","7393","7395","7399","7534","7535","7538","7542","7549","8111","8734","8743","8911","8931","8999"]},"icon":"services"},"error":null,"description":"","detail":null,"amount":50000,"currency":860,"commission":0,"account":[{"name":"contract_number","title":"Номер договора","value":"998904325801","main":true},{"name":"phone_number","title":"Номер телефона","value":"998904325801","main":false},{"name":"order_id","title":"Номер заказа","value":"99","main":false},{"name":"xEntityTaxpayerID","title":"ИНН юр.лица","value":"309412564"},{"name":"commission","title":"Стоимость услуги","value":"0.00 сум"}],"card":{"number":"986020******5138","expire":"2803"},"creator":null,"payer":{"phone":"998904325801"},"merchant":{"_id":"65f4409187d100894404b0be","name":"MegaGo","organization":"ООО «\"TOTMEGA\" MCHJ»","address":"","business_id":"65a0e0ee5c8188fb6e9298b4","epos":{"merchantId":"011800492427503","terminalId":"35620620"},"restrictions":null,"date":1710506129510,"logo":"https://cdn.paycom.uz/merchants/c16cb319da506e40affa30dc184d2da7e96c6795.png","type":"Прочие услуги","terms":null},"meta":{"source":"subscribe","owner":"65f4409187d100894404b0be","host":"dc0-payme-app4-172-17-9-165","source_cancel":"subscribe"},"processing_id":1,"fiscal":{"receipt_id":905477379,"date":"20250129210223","fiscal_sign":"165191254044","message":"accepted","processed_date":1738166543857,"qr_code_url":"https://ofd.soliq.uz/epi?t=EP000000000356&r=905477379&c=20250129210223&s=165191254044","status_code":0,"terminal_id":"EP000000000356","type":0,"cancellation_result":{"receipt_id":905561922,"date":"20250129210308","fiscal_sign":"395150401522","message":"accepted","processed_date":1738166589050,"qr_code_url":"https://ofd.soliq.uz/epi?t=EP000000000356&r=905561922&c=20250129210308&s=395150401522","status_code":0,"terminal_id":"EP000000000356","type":0}}}}}', true));
            }
        }
    ]);
});

it('create receipt test', function () {
    $receiptService = new ReceiptService(Http::baseUrl('http://localhost/payme'));
    $result = $receiptService->create(CreateReceiptRequest::from([
        'amount' => 50000,
        'account' => ReceiptAccount::from([
            'phone' => '998901112233',
            'contractNumber' => 1,
            'orderId' => 1
        ])
    ]));
    expect($result->account)->toBeInstanceOf(DataCollection::class)
        ->and($result->_internalReqId)->toBeString()
        ->and($result->amount)->toBe(50000)
        ->and($result->state)->toBeInstanceOf(ReceiptState::class)->toBe(ReceiptState::NEW)
        ->and($result->category)->toBeInstanceOf(Category::class)
        ->and($result->merchant)->toBeInstanceOf(Merchant::class)
        ->and($result->merchant->epos)->toBeInstanceOf(Epos::class);

});

it('pay receipt test', function () {
    $receiptService = new ReceiptService(Http::baseUrl('http://localhost/payme'));
    $result = $receiptService->pay('testId', 'testToken');
    expect($result->account)->toBeInstanceOf(DataCollection::class)
        ->and($result->_internalReqId)->toBeString()
        ->and($result->amount)->toBe(50000)
        ->and($result->category)->toBeInstanceOf(Category::class)
        ->and($result->merchant)->toBeInstanceOf(Merchant::class)
        ->and($result->merchant->epos)->toBeInstanceOf(Epos::class)
        ->and($result->isOk())->toBeTrue()
        ->and($result->category->title)->toBe('услуги');

});

it('cancel receipt test', function () {
    $receiptService = new ReceiptService(Http::baseUrl('http://localhost/payme'));
    $result = $receiptService->cancel('testId');
    expect($result->account)->toBeInstanceOf(DataCollection::class)
        ->and($result->_internalReqId)->toBeString()
        ->and($result->amount)->toBe(50000)
        ->and($result->category)->toBeString()
        ->and($result->merchant)->toBeInstanceOf(Merchant::class)
        ->and($result->merchant->epos)->toBeInstanceOf(Epos::class)
        ->and($result->state)->toBeInstanceOf(ReceiptState::class)->toBe(ReceiptState::WAITING_FOR_CANCELLATION)
        ->and($result->category)->toBe('5af41703423cde1210b0208e')
        ->and($result->fiscal)->toBeInstanceOf(FiscalData::class)
        ->and($result->fiscal->qrCodeUrl)->toBeUrl();

});

it('check receipt test', function () {
    $receiptService = new ReceiptService(Http::baseUrl('http://localhost/payme'));
    $result = $receiptService->check('testId');
    expect($result->state)->toBeInstanceOf(ReceiptState::class)->toBe(ReceiptState::CANCELLED);

});

it('get receipt test', function () {
    $receiptService = new ReceiptService(Http::baseUrl('http://localhost/payme'));
    $result = $receiptService->get('testId');
    expect($result->account)->toBeInstanceOf(DataCollection::class)
        ->and($result->_internalReqId)->toBeString()
        ->and($result->amount)->toBe(50000)
        ->and($result->category)->toBeInstanceOf(Category::class)
        ->and($result->merchant)->toBeInstanceOf(Merchant::class)
        ->and($result->merchant->epos)->toBeInstanceOf(Epos::class)
        ->and($result->state)->toBeInstanceOf(ReceiptState::class)->toBe(ReceiptState::CANCELLED)
        ->and($result->fiscal)->toBeInstanceOf(FiscalData::class)
        ->and($result->fiscal->qrCodeUrl)->toBeUrl();

});
