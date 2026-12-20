<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\NumberingSettings;
use App\Domains\Organization\Services\BranchService;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateNumberingRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'document_type' => (string) $this->route('documentType'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organizationId = (string) app(TenantResolver::class)->getOrganizationId();
        $documentType = (string) $this->route('documentType');
        $branchId = $this->filled('branch_id') ? (string) $this->input('branch_id') : null;

        if ($branchId !== null && preg_match('/^[0-9a-fA-F-]{36}$/', $branchId) === 1) {
            abort_unless(app(BranchService::class)->belongsTo($branchId, $organizationId), 422, 'That branch is not one of this organization\'s.');
        }

        $base = [
            'document_type' => ['required', Rule::in(NumberingSettings::TYPES)],
            'branch_id' => ['nullable', 'uuid'],
        ];

        if (! in_array($documentType, NumberingSettings::TYPES, true)) {
            return $base;
        }

        return [
            ...$base,
            ...app(NumberingSettings::class)->rules($organizationId, $documentType, $this->input('reset'), $branchId),
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return NumberingSettings::messages();
    }
}
