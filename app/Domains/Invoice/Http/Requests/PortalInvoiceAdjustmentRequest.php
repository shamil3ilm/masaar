<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Enums\AdjustmentKind;
use App\Domains\Invoice\Services\InvoiceAdjustments;
use App\Domains\Invoice\Services\InvoiceFinder;
use App\Domains\Organization\Http\Middleware\PortalTenant;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;

class PortalInvoiceAdjustmentRequest extends FormRequest
{
    public function authorize(): bool
    {
        $organizationId = (string) $this->attributes->get(PortalTenant::ORG_ID);
        $invoiceId = (string) $this->route('invoiceId');

        try {
            $invoice = app(InvoiceFinder::class)->findWithLines($organizationId, $invoiceId);
        } catch (ModelNotFoundException) {
            abort(404);
        }

        abort_if(Gate::denies('issue', $invoice), 403, __('You cannot issue invoices at this branch.'));

        return true;
    }

    protected function prepareForValidation(): void
    {
        if ($this->boolean('change')) {
            return;
        }

        $kind = AdjustmentKind::tryFrom((string) $this->input('kind'));
        $discount = $kind === AdjustmentKind::Discount;

        $this->merge([
            'lines' => array_values(array_filter(
                (array) $this->input('lines', []),
                fn ($line): bool => is_array($line) && filled($line['line'] ?? null)
                    && ($discount ? filled($line['chosen'] ?? null) : filled($line['quantity'] ?? null) && (float) $line['quantity'] > 0),
            )),
            'items' => array_values(array_filter(
                (array) $this->input('items', []),
                fn ($item): bool => is_array($item) && filled($item['description'] ?? null),
            )),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        if ($this->boolean('change')) {
            return [];
        }

        return [
            ...InvoiceAdjustments::rules(),
            'discount_by' => ['nullable', 'in:amount,percent'],
        ];
    }
}
