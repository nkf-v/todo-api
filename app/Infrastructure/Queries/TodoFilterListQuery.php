<?php

namespace App\Infrastructure\Queries;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\OrderValues;
use App\Application\Queries\Enums\SortValues;
use App\Application\Queries\Enums\StatusValues;
use App\Application\Queries\TodoFilterListQueryInterface;
use App\Domain\Todo\Enums\Priority;
use App\Models\Todo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Psr\Clock\ClockInterface;

class TodoFilterListQuery implements TodoFilterListQueryInterface
{
    private ?int $userId;
    private ?StatusValues $status;

    /**
     * @var Priority[]
     */
    private array $priority = [];
    private ?DeadlineValues $deadline;
    private ?string $search;

    /**
     * @var SortValues[]
     */
    private array $sorts = [];

    /**
     * @var OrderValues[]
     */
    private array $orders = [];

    public function __construct(
        private readonly ClockInterface $clock,
    ) {
    }

    public function setUserId(int $userId): static
    {
        $this->userId = $userId;
        return $this;
    }

    public function setStatus(?StatusValues $status): static
    {
        $this->status = $status;
        return $this;
    }

    public function setPriority(array $priority): static
    {
        $this->priority = $priority;
        return $this;
    }

    public function setDeadline(?DeadlineValues $deadline): static
    {
        $this->deadline = $deadline;
        return $this;
    }

    public function setSearch(?string $search): static
    {
        $this->search = $search;
        return $this;
    }


    public function setSorts(array $sorts): static
    {
        $this->sorts = $sorts;
        return $this;
    }

    public function setOrders(array $orders): static
    {
        $this->orders = $orders;
        return $this;
    }

    public function execute(): Collection
    {
        $query = Todo::query();

        if ($this->userId !== null) {
            $query = $query->where('user_id', $this->userId);
        }

        $query = match ($this->status) {
            StatusValues::Completed => $query->where('is_completed', true),
            StatusValues::Pending => $query->where('is_completed', false),
            default => $query,
        };

        if ($this->priority !== []) {
            $query->whereIn('priority', $this->priority);
        }

        $now = $this->clock->now();

        $query = match ($this->deadline) {
            DeadlineValues::Overdue
            => $query->whereNotNull('deadline')
                ->where('deadline', '<', $now),
            DeadlineValues::Upcoming
            => $query->whereNotNull('deadline')
                ->where('deadline', '>=', $now),
            default => $query,

        };

        if ($this->search !== null) {
            $query = $query->where('title', 'ilike', '%' . $this->search . '%');
        }

        foreach ($this->sorts as $index => $sort) {
            $order = $this->orders[$index] ?? OrderValues::Desc;
            $query = match ($sort) {
                SortValues::CreatedAt => $query->orderBy('created_at', $order->value),
                SortValues::Deadline => $query->orderBy('deadline', $order->value),
                SortValues::Priority => $query
                    ->orderBy(Db::raw("priority = '" . Priority::High->value . "'"), $order->value)
                    ->orderBy(Db::raw("priority = '" . Priority::Medium->value . "'"), $order->value)
                    ->orderBy(Db::raw("priority = '" . Priority::Low->value . "'"), $order->value),
                default => $query,
            };
        }

        $query->orderBy('id', OrderValues::Desc->value);

        return $query->get();
    }
}
