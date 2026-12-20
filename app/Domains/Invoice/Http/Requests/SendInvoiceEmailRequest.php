<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\InvoiceFinder;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class SendInvoiceEmailRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $organizationId = $this->portalOrganizationId($this);
        $invoiceId = (string) $this->route('invoiceId');

        try {
            $invoice = app(InvoiceFinder::class)->find($organizationId, $invoiceId);
        } catch (ModelNotFoundException) {
            abort(404);
        }

        abort_if(Gate::denies('issue', $invoice), 403, __('You cannot send invoices from this branch.'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'email' => ['required', 'email', 'max:255'],
        ];
    }
}
