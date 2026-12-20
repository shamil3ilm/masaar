<?php

declare(strict_types=1);

namespace App\Domains\Branding\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ImportThemeRequest extends FormRequest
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
            'theme_json' => ['required', 'string', 'max:20000'],
        ];
    }
}
