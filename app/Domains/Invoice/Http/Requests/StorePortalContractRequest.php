<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\ProgressBilling;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class StorePortalContractRequest extends FormRequest
{
    public function authorize(): bool
    {
        app(TenantResolver::class)->getOrganization() ?? abort(404);

        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'stages' => array_values(array_filter(
                (array) $this->input('stages', []),
                fn (mixed $stage): bool => is_array($stage) && filled($stage['name'] ?? null),
            )),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organization = app(TenantResolver::class)->getOrganization() ?? abort(404);

        return app(ProgressBilling::class)->contractRules($organization);
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            back()->withInput()->withErrors($validator->errors())->with('error', collect($validator->errors()->all())->first())
        );
    }
}
