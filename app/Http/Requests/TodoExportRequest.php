<?php

namespace App\Http\Requests;

use App\Infrastructure\Export\ExportFormats;
use Illuminate\Validation\Rule;

class TodoExportRequest extends GetTodoListRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return parent::rules() + [
            'format' => ['required', Rule::enum(ExportFormats::class)],
        ];
    }
}
