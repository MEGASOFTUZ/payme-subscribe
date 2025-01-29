<?php

namespace Megago\PaymeSubscribe\Enum;

enum ReceiptState: int
{
    case NEW = 0;
    case CREATE_TRANSACTION_MERCHANT = 1;
    case WITHDRAWING_MONEY_FROM_CARD = 2;
    case CLOSE_TRANSACTION_MERCHANT = 3;
    case PAID = 4;
    case HOLD_SUCCESS = 5;
    case HOLD_PENDING = 6;
    case PAUSED = 20;
    case WAITING_FOR_CANCELLATION = 21;
    case WAITING_FOR_CANCELLATION_FROM_MERCHANT = 30;
    case CANCELLED = 50;
}
