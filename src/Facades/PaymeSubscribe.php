<?php

namespace Megago\PaymeSubscribe\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @see \Megago\PaymeSubscribe\PaymeSubscribe
 */
class PaymeSubscribe extends Facade
{
    protected static function getFacadeAccessor(): string
    {
        return \Megago\PaymeSubscribe\PaymeSubscribe::class;
    }
}
