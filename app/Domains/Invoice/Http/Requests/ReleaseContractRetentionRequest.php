<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\ProgressBilling;
use App\Domains\Organization\Http\Middleware\PortalTenant;
use Illuminate\Foundation\Http\FormRequest;

class ReleaseContractRetentionRequest extends FormRequest
{
    public function authorize(): bool
    {
        $orgId = (string) $this->attributes->get(PortalTenant::ORG_ID);
        app(ProgressBilling::class)->find($orgId, (string) $this->route('contractId')) ?? abort(404);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'amount' => ['nullable', 'numeric', 'gt:0', 'decimal:0,2'],
            'issue_date' => ['nullable', 'date'],
        ];
    }
}
