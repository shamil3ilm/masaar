<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListNumberingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'branch_id' => ['nullable', 'uuid'],
        ];
    }
}
