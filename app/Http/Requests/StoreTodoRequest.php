<?php

namespace App\Http\Requests;

use App\Domain\Todo\Enums\Priority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['string', 'max:1000', 'nullable'],
            'is_completed' => ['boolean'],
            'deadline' => ['date', 'nullable'],
            'priority' => [Rule::enum(Priority::class), 'nullable'],
        ];
    }
}
