<?php

namespace App\Application\Export;

use App\Infrastructure\Export\ExportFormats;
use Illuminate\Support\Collection;

interface ExportTodoInterface
{
    /**
     * @param resource $output
     */
    public function execute($output, Collection $todoList): void;

    public function isApply(ExportFormats $format): bool;
}
