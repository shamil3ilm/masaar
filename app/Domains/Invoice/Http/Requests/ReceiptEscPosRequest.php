<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use Illuminate\Validation\Rule;

class ReceiptEscPosRequest extends ReceiptImageRequest
{
    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'cut' => ['nullable', 'boolean'],
            'drawer' => ['nullable', Rule::in(['2', '5'])],
        ];
    }
}
