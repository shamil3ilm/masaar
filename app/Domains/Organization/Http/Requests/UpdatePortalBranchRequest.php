<?php

declare(strict_types=1);

namespace App\Domains\Organization\Http\Requests;

use App\Domains\Compliance\Engine\Contracts\SellerRules;
use App\Domains\Compliance\Engine\Services\JurisdictionResolver;
use App\Domains\Invoice\Enums\PaperSize;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\BranchService;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdatePortalBranchRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    /** The address fields a branch keeps, and the widths its columns hold. */
    private const ADDRESS = [
        'street' => 255,
        'building_number' => 4,
        'district' => 100,
        'city' => 100,
        'postal_code' => 5,
    ];

    public function authorize(): bool
    {
        $organization = $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can manage its branches.'),
        );
        $branchId = $this->route('branchId');

        if (is_string($branchId)) {
            app(BranchService::class)->find((string) $organization->id, $branchId) ?? abort(404);
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $country = $this->countryRules();
        $seller = $country->rules(complete: true);
        $rules = [
            'paper' => ['nullable', Rule::enum(PaperSize::class)],
            'dpi' => ['nullable', 'integer', 'between:100,600'],
            'dots' => ['nullable', 'integer', 'between:64,1280', 'multiple_of:8'],
            'name' => ['required', 'string', 'max:255'],
            'name_ar' => ['nullable', 'string', 'max:255'],
            'additional_number' => ['nullable', 'string', 'regex:/^\d{4}$/'],
        ];

        foreach (self::ADDRESS as $field => $width) {
            $rules[$field] = [...($seller[$field] ?? ['nullable', 'string']), 'max:'.$width];
        }

        if (array_key_exists('cr_number', $seller)) {
            $rules['cr_number'] = ['nullable', 'string', 'regex:/^[A-Za-z0-9]{1,50}$/'];
        }

        if ($country->branchRegions() !== []) {
            $rules['emirate'] = ['required', 'string', Rule::in(array_keys($country->branchRegions()))];
        }

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            ...$this->countryRules()->messages(),
            'additional_number.regex' => __('The additional number is 4 digits.'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function branchData(): array
    {
        $validated = $this->validated();
        unset($validated['paper'], $validated['dpi'], $validated['dots']);

        foreach (array_keys(self::ADDRESS) as $field) {
            $validated[$field] = (string) ($validated[$field] ?? '');
        }

        return $validated;
    }

    private function countryRules(): SellerRules
    {
        $organization = $this->portalOrganization(
            app(TenantResolver::class),
            $this,
            __('Only an administrator of this organization can manage its branches.'),
        );

        return app(JurisdictionResolver::class)->forRules($organization)->sellerRules();
    }
}
