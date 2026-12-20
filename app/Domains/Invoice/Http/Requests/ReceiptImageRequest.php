<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Enums\PaperSize;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ReceiptImageRequest extends FormRequest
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
            'paper' => ['nullable', Rule::in([PaperSize::Roll80->value, PaperSize::Roll58->value])],
            'dots' => ['nullable', 'integer', 'between:64,1280', 'multiple_of:8'],
            'dpi' => ['nullable', 'integer', 'between:100,600'],
        ];
    }
}
