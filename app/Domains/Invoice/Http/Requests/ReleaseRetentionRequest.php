<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

class ReleaseRetentionRequest extends ContractDatesRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'amount' => ['nullable', 'numeric', 'gt:0', 'decimal:0,2'],
            ...parent::rules(),
        ];
    }
}
