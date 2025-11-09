<?php

namespace App\Models;

use App\Domain\Todo\Enums\Priority;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * @property int id
 * @property int user_id
 * @property string title
 * @property string description
 * @property Priority priority
 * @property Carbon deadline
 * @property bool is_completed
 * @property Carbon created_at
 * @property Carbon updated_at
 */
class Todo extends Model
{
    protected $casts = [
        'priority' => Priority::class,
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
