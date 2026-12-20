<?php

declare(strict_types=1);

namespace App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Requests;

use App\Domains\Compliance\Networks\Peppol\Models\PeppolDocument;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ListDocumentsRequest extends FormRequest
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
            'direction' => ['sometimes', Rule::in([PeppolDocument::DIRECTION_IN, PeppolDocument::DIRECTION_OUT])],
            'status' => ['sometimes', 'string', 'max:20'],
        ];
    }
}
