<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Models\InsuranceSplit;
use App\Domains\Invoice\Services\InsuranceSplits;
use App\Domains\Invoice\Support\AdjustmentReason;
use App\Domains\Organization\Http\Middleware\PortalTenant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class SettlePortalInsuranceSplitRequest extends FormRequest
{
    public function authorize(): bool
    {
        $orgId = (string) $this->attributes->get(PortalTenant::ORG_ID);
        $split = app(InsuranceSplits::class)->find($orgId, (string) $this->route('splitId')) ?? abort(404);

        foreach ($split->invoices as $invoice) {
            abort_if(Gate::denies('issue', $invoice), 403, __('You cannot issue invoices at this branch.'));
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'approved' => ['required', 'numeric', 'min:0', 'decimal:0,2'],
            'decision' => ['nullable', Rule::in([InsuranceSplit::NOT_COVERED, InsuranceSplit::PRICE])],
            'adjustment_reason' => ['nullable', 'string', Rule::in(AdjustmentReason::values())],
        ];
    }
}
