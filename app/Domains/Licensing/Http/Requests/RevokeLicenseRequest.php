<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Platform\Approvals\Approvals;
use App\Http\Responses\ApiResponse;
use Illuminate\Http\Exceptions\HttpResponseException;

class RevokeLicenseRequest extends OptionalLicenseReasonRequest
{
    public function authorize(): bool
    {
        if (app(Approvals::class)->holds('licences.revoke', $this->user())) {
            throw new HttpResponseException(
                ApiResponse::error(__('This change waits for approval. Ask for it in the admin console, where the approvers see it.'), 409)
            );
        }

        return true;
    }
}
