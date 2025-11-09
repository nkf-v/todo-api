<?php

namespace App\Http\Controllers;

use App\Application\Export\ExportTodoInterface;
use App\Application\UseCases\Todo\Dto\Factory\GetTodoListParamsFactory;
use App\Application\UseCases\Todo\GetTodoList;
use App\Http\Requests\TodoExportRequest;
use App\Infrastructure\Export\ExportFormats;
use Psr\Clock\ClockInterface;
use Symfony\Component\HttpFoundation\Response as ResponseAlias;
use Symfony\Component\HttpFoundation\StreamedResponse;

class TodoExportController extends Controller
{
    public function __construct(
        private readonly GetTodoList $getTodoList,
        private readonly ClockInterface $clock,
        /**
         * @var ExportTodoInterface[]
         */
        private readonly iterable $exporters,
    ) {
    }

    public function __invoke(TodoExportRequest $request, GetTodoListParamsFactory $getTodoListParamsFactory): StreamedResponse
    {
        $todoList = $this->getTodoList->execute($getTodoListParamsFactory->fromRequest($request));

        $format = ExportFormats::from($request->query('format'));

        $filename = "todos-{$this->clock->now()->getTimestamp()}.{$format->value}";

        /**
         * @var ExportTodoInterface $exporter
         */
        $exporter = null;
        foreach ($this->exporters as $exporterItem) {
            if ($exporterItem->isApply($format)) {
                $exporter = $exporterItem;
            }
        }

        $contentType = match ($format) {
            ExportFormats::Json => 'application/json',
            ExportFormats::CSV => 'text/csv',
        };

        return new StreamedResponse(function () use ($exporter, $todoList) {
            $output = fopen('php://output', 'w');
            $exporter->execute($output, $todoList);
            fclose($output);
        }, ResponseAlias::HTTP_OK, [
            'Content-Type' => $contentType,
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
