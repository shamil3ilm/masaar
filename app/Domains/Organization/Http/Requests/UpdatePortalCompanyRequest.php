<?php

declare(strict_types=1);

namespace App\Domains\Organization\Http\Requests;

use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Models\Organization;
use App\Domains\Organization\Rules\CompanyProfileRules;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePortalCompanyRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can change its details.'),
        );

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organization = $this->organization();

        return CompanyProfileRules::rules($organization->country, complete: true, existing: $organization);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return CompanyProfileRules::messages($this->organization()->country);
    }

    private function organization(): Organization
    {
        return $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can change its details.'),
        );
    }
}
