<?php

namespace App\Http\Requests;

use App\Domain\Todo\Enums\Priority;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CompleteUpdateTodoRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'title' => ['string', 'max:255', 'required'],
            'is_completed' => ['boolean', 'required'],
            'description' => ['string', 'max:1000', 'nullable', 'required'],
            'deadline' => ['date', 'nullable', 'required'],
            'priority' => [Rule::enum(Priority::class), 'required'],
        ];
    }
}
