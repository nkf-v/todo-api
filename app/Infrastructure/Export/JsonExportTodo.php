<?php

namespace App\Infrastructure\Export;

use App\Application\Export\ExportTodoInterface;
use Illuminate\Support\Collection;

class JsonExportTodo implements ExportTodoInterface
{
    private const CHUNK_SIZE = 100;
    /**
     * @param resource $output
     * @return void
     */
    public function execute($output, Collection $todoList): void
    {
        fwrite($output, '[');

        $first = true;

        $todoList->chunk(self::CHUNK_SIZE)->each(function (Collection $list) use ($output, &$first) {
            foreach ($list as $item) {
                if (!$first) {
                    fwrite($output, ',');
                }

                fwrite($output, json_encode($item->toArray()));

                $first = false;
            }

            ob_flush();
            flush();
        });

        fwrite($output, ']');
    }

    public function isApply(ExportFormats $format): bool
    {
        return $format === ExportFormats::Json;
    }
}
