<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Compliance\Engine\Services\JurisdictionResolver;
use App\Domains\Invoice\Models\BusinessQrCode;
use App\Domains\Invoice\Services\BusinessQrCodes;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class StorePortalQrCodeRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganizationId($this, __('Only an administrator of this organization can change its QR codes.'));

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $kind = (string) $this->input('kind');

        if (! in_array($kind, BusinessQrCode::KINDS, true)) {
            return [
                'kind' => ['required', Rule::in(BusinessQrCode::KINDS)],
            ];
        }

        $organization = app(TenantResolver::class)->getOrganization();

        return [
            'kind' => ['required', Rule::in(BusinessQrCode::KINDS)],
            ...app(BusinessQrCodes::class)->rules($kind),
            'label' => [...app(JurisdictionResolver::class)->forRules($organization)->languageRules()->arabicTextRules(), 'max:80'],
        ];
    }

    protected function failedValidation(Validator $validator): void
    {
        $kind = (string) $this->input('kind');
        $bag = in_array($kind, BusinessQrCode::KINDS, true) && ! $validator->errors()->has('kind') ? $kind : 'default';

        throw (new ValidationException($validator))
            ->errorBag($bag)
            ->redirectTo($this->getRedirectUrl());
    }
}
