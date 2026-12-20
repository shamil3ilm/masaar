<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\NumberingSettings;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\Tills;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\ValidationException;

class UpdatePortalNumberingRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $organizationId = $this->portalOrganizationId($this, __('Only an administrator of this organization can change its numbering.'));
        $documentType = (string) $this->route('documentType');

        abort_unless(in_array($documentType, NumberingSettings::TYPES, true), 404);

        $branchId = $this->filled('branch_id') ? (string) $this->input('branch_id') : null;
        abort_unless($branchId === null || in_array($branchId, array_column(app(Tills::class)->series($organizationId), 'id'), true), 404);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organizationId = $this->portalOrganizationId($this, __('Only an administrator of this organization can change its numbering.'));
        $documentType = (string) $this->route('documentType');
        $branchId = $this->filled('branch_id') ? (string) $this->input('branch_id') : null;

        return app(NumberingSettings::class)->rules($organizationId, $documentType, $this->input('reset'), $branchId);
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return NumberingSettings::messages();
    }

    protected function failedValidation(Validator $validator): void
    {
        throw (new ValidationException($validator))
            ->errorBag((string) $this->route('documentType'))
            ->redirectTo($this->getRedirectUrl());
    }
}
