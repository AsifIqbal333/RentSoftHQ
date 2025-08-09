<?php

namespace App\Enums;

enum UserRole: int
{
    case ADMIN = 1;
    case OWNER = 2;
    case MANAGER = 3;
    case USER = 4;
    case TENANT = 5;
}
