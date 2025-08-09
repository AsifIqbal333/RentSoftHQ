<?php

namespace App\Enums;

enum PaymentMode: string
{
    case CASH = "cash";
    case CARD = 'card';
}
