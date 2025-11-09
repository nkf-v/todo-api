<?php

namespace App\Application\UseCases\Todo;

use App\Application\Queries\TodoFilterListQueryInterface;
use App\Application\UseCases\Todo\Dto\GetTodoListParams;
use Illuminate\Support\Collection;

class GetTodoList
{
    public function __construct(
        private readonly TodoFilterListQueryInterface $query,
    ) {
    }

    public function execute(GetTodoListParams $params): Collection
    {
        return $this->query
            ->setUserId($params->userId)
            ->setStatus($params->status)
            ->setPriority($params->priority)
            ->setDeadline($params->deadline)
            ->setSearch($params->search)
            ->setSorts($params->sorts)
            ->setOrders($params->orders)
            ->execute();
    }
}
