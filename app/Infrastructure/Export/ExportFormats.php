<?php

namespace App\Infrastructure\Export;

enum ExportFormats: string
{
    case CSV = 'csv';
    case Json = 'json';
}
