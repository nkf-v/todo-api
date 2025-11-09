<?php

namespace App\Application\Queries\Enums;

enum SortValues: string
{
    case CreatedAt = 'created_at';
    case Deadline = 'deadline';
    case Priority = 'priority';
}
