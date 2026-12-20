<?php

declare(strict_types=1);

namespace App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Requests;

use App\Domains\Compliance\Countries\UnitedArabEmirates\Models\ProviderAppointment;
use App\Domains\Compliance\Countries\UnitedArabEmirates\Support\Portal;
use App\Domains\Compliance\Networks\Peppol\Gateways\AspGatewayResolver;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProviderAppointmentRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $organization = $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can change its details.'),
        );
        abort_unless(Portal::offers($organization), 404);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'provider' => ['required', 'string', Rule::in(array_keys(AspGatewayResolver::configured()))],
            'status' => ['required', Rule::in([ProviderAppointment::PENDING, ProviderAppointment::APPOINTED])],
            'appointed_at' => ['nullable', 'required_if:status,'.ProviderAppointment::APPOINTED, 'date', 'before_or_equal:today'],
            'reference' => ['nullable', 'string', 'max:255'],
            'deadline_on' => ['nullable', 'date'],
        ];
    }
}
