<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ExtendLicenseRequest extends FormRequest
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
            'days' => 'required|integer|min:1|max:3650',
        ];
    }
}
