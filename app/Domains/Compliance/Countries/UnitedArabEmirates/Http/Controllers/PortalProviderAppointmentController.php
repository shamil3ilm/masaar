<?php

declare(strict_types=1);

namespace App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Controllers;

use App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Requests\UpdateProviderAppointmentRequest;
use App\Domains\Compliance\Countries\UnitedArabEmirates\Support\Portal;
use App\Domains\Compliance\Countries\UnitedArabEmirates\Support\ProviderAppointments;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;
use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;

/**
 * A UAE organization records the service provider it appointed, on its
 * company page: which one (by purpose, among those the platform works with),
 * whether the appointment is done, when, its reference, and the organization's
 * own last date if its revenue band sets another (UAE Electronic Invoicing
 * Guidelines v1.1, p14, p19, p38-39). Its administrators only.
 */
class PortalProviderAppointmentController extends Controller
{
    use ResolvesPortalOrganization;

    public function __construct(
        private readonly TenantResolver $tenant,
        private readonly ProviderAppointments $appointments,
    ) {}

    /**
     * POST /portal/company/service-provider
     */
    public function update(UpdateProviderAppointmentRequest $request): RedirectResponse
    {
        $organization = $this->portalOrganization($this->tenant, $request, __('Only an administrator of this organization can change its details.'));
        abort_unless(Portal::offers($organization), 404);

        $validated = $request->validated();

        $this->appointments->record($organization, $validated, (string) $request->user()?->id);

        return redirect()->route('portal.company.edit')->with('success', __('Service provider appointment saved.'));
    }
}
