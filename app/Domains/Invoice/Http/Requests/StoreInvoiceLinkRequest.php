<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\InvoiceLinks;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreInvoiceLinkRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    protected $errorBag = 'link';

    public function authorize(): bool
    {
        $this->portalOrganizationId($this);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'invoice_number' => ['required', 'string', 'max:100'],
            'lifetime' => ['nullable', Rule::in(['never', ...array_map('strval', InvoiceLinks::LIFETIMES)])],
        ];
    }
}
