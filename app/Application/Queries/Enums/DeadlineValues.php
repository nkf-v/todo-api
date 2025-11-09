<?php

namespace App\Application\Queries\Enums;

enum DeadlineValues: string
{
    case Overdue = 'overdue';
    case Upcoming = 'upcoming';
}
