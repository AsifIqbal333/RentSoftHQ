<?php

namespace App\Enums;

enum RepairStatus: string
{
    case PENDING = "pending";
    case INPROGRESS = 'in_progress';
    case COMPLETED = "completed";
    case CANCELLED = "cancelled";
}
