<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ListDeliveryNotesRequest extends FormRequest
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
            'customer_id' => ['nullable', 'uuid'],
            'invoiced' => ['nullable', 'boolean'],
        ];
    }
}
