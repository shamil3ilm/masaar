<?php

declare(strict_types=1);

namespace App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateEinvoicingStartRequest extends FormRequest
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
            'einvoicing_start' => ['nullable', 'date_format:Y-m-d'],
        ];
    }
}
