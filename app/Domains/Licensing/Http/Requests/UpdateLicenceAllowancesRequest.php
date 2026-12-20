<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Licensing\Models\License;
use Illuminate\Foundation\Http\FormRequest;

class UpdateLicenceAllowancesRequest extends FormRequest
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
            'invoices_per_month' => ['nullable', 'integer', 'min:1', 'max:'.(License::UNLIMITED - 1)],
            'calls_per_day' => ['nullable', 'integer', 'min:1', 'max:'.(License::UNLIMITED - 1)],
        ];
    }
}
