<?php

namespace App\Infrastructure\Export;

use App\Application\Export\ExportTodoInterface;
use Illuminate\Support\Collection;

class CsvExportTodo implements ExportTodoInterface
{
    private const CHUNK_SIZE = 100;

    /**
     * @param resource $output
     */
    public function execute($output, Collection $todoList): void
    {
        $todoList->chunk(self::CHUNK_SIZE)->each(function (Collection $list) use ($output, &$first) {
            foreach ($list as $item) {
                fputcsv(
                    stream: $output,
                    fields: $item->toArray(),
                    escape: '',
                );
            }

            ob_flush();
            flush();
        });
    }

    public function isApply(ExportFormats $format): bool
    {
        return $format === ExportFormats::CSV;
    }
}
