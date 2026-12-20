<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Models\InsuranceSplit;
use App\Domains\Invoice\Support\AdjustmentReason;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class SettleInsuranceSplitRequest extends FormRequest
{
    public function authorize(): bool
    {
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
            'adjustment_reason' => ['nullable', 'string', Rule::in([...AdjustmentReason::values(), ...array_keys(AdjustmentReason::OFFICIAL)])],
        ];
    }
}
