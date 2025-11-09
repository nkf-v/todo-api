<?php

namespace App\Http\Requests;

use App\Application\Queries\Enums\DeadlineValues;
use App\Application\Queries\Enums\OrderValues;
use App\Application\Queries\Enums\SortValues;
use App\Application\Queries\Enums\StatusValues;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GetTodoListRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'status' => ['sometimes', 'required', Rule::enum(StatusValues::class)],
            'priority' => [
                'sometimes',
                'required',
                'string',
                'regex:/^(high|medium|low)(,(high|medium|low))*$/',
            ],
            'search' => ['sometimes', 'required', 'string', 'max:255'],
            'deadline' => ['sometimes', Rule::enum(DeadlineValues::class)],

            'sort' => ['sometimes', 'required', 'array'],
            'sort.*' => ['string', Rule::enum(SortValues::class)],

            'order' => ['sometimes', 'required', 'array'],
            'order.*' => ['string', Rule::enum(OrderValues::class)],
        ];
    }

    public function messages(): array
    {
        return [
            'priority.regex' => 'Формат priority неверен. Допустимые значения: high, medium, low, разделенные запятыми.',
        ];
    }
}
