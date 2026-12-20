<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Licensing\Enums\LicenseEnvironment;
use App\Domains\Licensing\Enums\LicenseStatus;
use App\Domains\Licensing\Enums\LicenseTier;
use App\Domains\Platform\Approvals\Approvals;
use App\Http\Responses\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Validation\Rule;

class StoreLicenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (app(Approvals::class)->holds('licences.issue', $this->user())) {
            throw new HttpResponseException(
                ApiResponse::error(__('This change waits for approval. Ask for it in the admin console, where the approvers see it.'), 409)
            );
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'org_id' => 'required|uuid|exists:organizations,id',
            'organization_name' => 'required|string|max:255',
            'contact_email' => 'required|email|max:255',
            'organization_vat' => 'sometimes|nullable|string|max:15',
            'contact_phone' => 'sometimes|nullable|string|max:20',
            'tier' => ['required', Rule::in(array_column(LicenseTier::cases(), 'value'))],
            'environment' => ['sometimes', Rule::in(array_column(LicenseEnvironment::cases(), 'value'))],
            'status' => ['sometimes', Rule::in(array_column(LicenseStatus::cases(), 'value'))],
            'invoices_per_month' => 'sometimes|integer|min:-1|max:4294967295',
            'calls_per_day' => 'sometimes|integer|min:-1|max:4294967295',
            'calls_per_min' => 'sometimes|integer|min:1',
            'max_organizations' => 'sometimes|integer|min:-1|max:4294967295',
            'features' => 'sometimes|array',
            'expires_at' => 'sometimes|nullable|date|after:now',
            'notes' => 'sometimes|nullable|string',
        ];
    }
}
