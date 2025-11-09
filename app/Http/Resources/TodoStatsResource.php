<?php

namespace App\Http\Resources;

use App\Domain\Todo\Enums\Priority;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TodoStatsResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'total' => $this->total,
            'completed' => $this->completed,
            'pending' => $this->pending,
            'overdue' => $this->overdue,
            'by_priority' => [
                'high' => $this->byPriority[Priority::High->value] ?? 0,
                'medium' => $this->byPriority[Priority::Medium->value] ?? 0,
                'low' => $this->byPriority[Priority::Low->value] ?? 0,
            ],
        ];
    }
}
