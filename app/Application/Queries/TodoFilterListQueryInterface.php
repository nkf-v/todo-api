<?php

namespace App\Application\Queries;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\StatusValues;
use Illuminate\Support\Collection;

interface TodoFilterListQueryInterface
{
    public function setUserId(int $userId): static;

    public function setStatus(StatusValues $status): static;

    public function setPriority(array $priority): static;

    public function setDeadline(DeadlineValues $deadline): static;

    public function setSearch(string $search): static;

    public function setSorts(array $sorts): static;

    public function setOrders(array $orders): static;

    public function execute(): Collection;
}
