<?php

namespace App\Domain\Todo\Enums;

enum Actions: string
{
    case Create = 'CREATE';
    case Read = 'READ';
    case Update = 'UPDATE';
    case Delete = 'DELETE';
}
