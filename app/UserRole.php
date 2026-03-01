<?php

namespace App;

enum UserRole: string
{
    case ADMINISTRATOR = 'administrator';
    case MANAGER = 'manager';
    case USER = 'user';
}
