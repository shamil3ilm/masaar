<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\SummaryInvoices;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;

class StorePortalDeliveryNoteRequest extends FormRequest
{
    public function authorize(): bool
    {
        app(TenantResolver::class)->getOrganization() ?? abort(404);

        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'lines' => array_values(array_filter(
                (array) $this->input('lines', []),
                fn (mixed $line): bool => is_array($line) && filled($line['description'] ?? null),
            )),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organization = app(TenantResolver::class)->getOrganization() ?? abort(404);

        return app(SummaryInvoices::class)->noteRules($organization);
    }
}
