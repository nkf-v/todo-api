<?php

namespace App\Http\Requests;

use App\Domain\Todo\Enums\Priority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['string', 'max:255', 'sometime'],
            'is_completed' => ['boolean', 'nullable'],
            'description' => ['string', 'max:1000', 'nullable'],
            'deadline' => ['date', 'nullable'],
            'priority' => [Rule::enum(Priority::class), 'nullable'],
        ];
    }
}
