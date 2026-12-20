<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Licensing\Enums\LicenseEnvironment;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CreatePortalApiKeyRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can manage its integrations.'),
        );

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'environment' => ['required', Rule::in(array_column(LicenseEnvironment::cases(), 'value'))],
            'scopes' => ['required', 'array', 'min:1'],
            'scopes.*' => ['string', 'max:64'],
            'expires_at' => ['nullable', 'date', 'after:today'],
            'allowed_ips' => ['nullable', 'string', 'max:2000'],
            'approval_reason' => ['nullable', 'string', 'max:2000'],
        ];
    }
}
