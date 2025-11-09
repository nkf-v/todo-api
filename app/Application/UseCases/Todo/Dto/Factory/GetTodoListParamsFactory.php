<?php

namespace App\Application\UseCases\Todo\Dto\Factory;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\OrderValues;
use App\Application\Queries\Enums\SortValues;
use App\Application\Queries\Enums\StatusValues;
use App\Application\UseCases\Todo\Dto\GetTodoListParams;
use App\Domain\Todo\Enums\Priority;
use App\Http\Requests\GetTodoListRequest;

class GetTodoListParamsFactory
{
    public function fromRequest(GetTodoListRequest $request): GetTodoListParams
    {
        $userId = $request->user()->id;

        $validated = $request->validated();

        $priorityStr = trim($validated['priority'] ?? '');

        $priority = [];
        if ($priorityStr !== '') {
            $priority = array_map(fn (string $value): Priority => Priority::from($value), explode(',', $priorityStr));
        }

        $search = trim($validated['search'] ?? '');
        if ($search === '') {
            $search = null;
        }

        $sorts = $request->sort ?? [];
        $sorts = array_map(fn (string $value): SortValues => SortValues::from($value), $sorts);

        $orders = $request->order ?? [];
        $orders = array_map(fn (string $value): OrderValues => OrderValues::from($value), $orders);

        return new GetTodoListParams(
            userId: $userId,
            status: StatusValues::tryFrom($request->status ?? ''),
            priority: $priority,
            deadline: DeadlineValues::tryFrom($request->deadline ?? ''),
            search: $search,
            sorts: $sorts,
            orders: $orders,
        );
    }
}
