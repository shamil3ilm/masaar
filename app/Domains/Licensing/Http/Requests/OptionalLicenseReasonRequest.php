<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class OptionalLicenseReasonRequest extends FormRequest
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
            'reason' => 'sometimes|nullable|string|max:255',
        ];
    }
}
