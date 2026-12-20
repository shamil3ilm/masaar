<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Services\Catalogue;
use App\Domains\Invoice\Support\CatalogueRules;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;

class SavePortalProductRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $organizationId = $this->portalOrganizationId($this);
        $productId = $this->route('productId');

        if (is_string($productId)) {
            app(Catalogue::class)->product($organizationId, $productId) ?? abort(404);
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        [$rules] = $this->pair();

        return $rules;
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        [, $messages] = $this->pair();

        return $messages;
    }

    /**
     * @return array{0: array<string, mixed>, 1: array<string, string>}
     */
    private function pair(): array
    {
        $organization = $this->portalOrganization(app(TenantResolver::class), $this);
        $productId = $this->route('productId');
        $product = is_string($productId)
            ? app(Catalogue::class)->product((string) $organization->id, $productId)
            : null;

        return app(CatalogueRules::class)->product($organization, $this, $product);
    }
}
