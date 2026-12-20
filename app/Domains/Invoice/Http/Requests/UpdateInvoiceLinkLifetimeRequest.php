<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\InvoiceLinks;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateInvoiceLinkLifetimeRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganizationId($this, __('Only an administrator of this organization can change how long its links last.'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'lifetime' => ['required', 'nullable', Rule::in(['never', ...array_map('strval', InvoiceLinks::LIFETIMES)])],
        ];
    }
}
