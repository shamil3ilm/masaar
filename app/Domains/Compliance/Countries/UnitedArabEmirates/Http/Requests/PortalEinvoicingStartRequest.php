<?php

declare(strict_types=1);

namespace App\Domains\Compliance\Countries\UnitedArabEmirates\Http\Requests;

use App\Domains\Compliance\Countries\UnitedArabEmirates\Support\Portal;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;

class PortalEinvoicingStartRequest extends UpdateEinvoicingStartRequest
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
}
