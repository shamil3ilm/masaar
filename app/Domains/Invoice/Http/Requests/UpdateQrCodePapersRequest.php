<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use Illuminate\Foundation\Http\FormRequest;

class UpdateQrCodePapersRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganizationId($this, __('Only an administrator of this organization can change its QR codes.'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'papers' => ['array'],
            'papers.*' => ['nullable', 'string', 'max:40'],
        ];
    }
}
