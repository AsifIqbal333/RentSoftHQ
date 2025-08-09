<?php

namespace App\Enums;

enum PaymentType: string
{
    case PARTIAL = "partial";
    case FULL = 'full';
}
