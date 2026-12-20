<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Licensing\Enums\LicenseEnvironment;
use App\Domains\Licensing\Enums\LicenseTier;
use App\Domains\Organization\Rules\VatNumber;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAdminLicenceRequest extends FormRequest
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
            'organization_name' => ['required', 'string', 'max:255'],
            'contact_email' => ['required', 'email', 'max:255'],
            'tier' => ['required', Rule::in(array_column(LicenseTier::cases(), 'value'))],
            'environment' => ['sometimes', 'required', Rule::in(array_column(LicenseEnvironment::cases(), 'value'))],
            'org_id' => ['nullable', 'uuid', 'exists:organizations,id'],
            'organization_vat' => ['nullable', 'string', new VatNumber],
            'contact_phone' => ['nullable', 'string', 'max:50'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
