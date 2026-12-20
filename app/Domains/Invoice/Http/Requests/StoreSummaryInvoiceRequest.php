<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSummaryInvoiceRequest extends FormRequest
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
            'customer_id' => ['required', 'uuid'],
            'from' => ['required', 'date'],
            'to' => ['required', 'date', 'after_or_equal:from'],
            'issue_date' => ['nullable', 'date'],
            'due_date' => ['nullable', 'date'],
        ];
    }
}
