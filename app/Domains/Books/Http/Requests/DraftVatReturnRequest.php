<?php

declare(strict_types=1);

namespace App\Domains\Books\Http\Requests;

use App\Domains\Books\Services\BooksCountry;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use App\Domains\Organization\Services\BranchScope;
use App\Domains\Organization\Services\TenantResolver;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class DraftVatReturnRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        if (app(BranchScope::class)->allowed() !== null) {
            throw new HttpResponseException(redirect()->route('portal.books.index')
                ->with('error', __('The VAT return covers every branch of the organization. Ask an owner, an administrator or the accountant to open it.')));
        }

        $this->portalOrganization(app(TenantResolver::class), $this);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        $organization = $this->portalOrganization(app(TenantResolver::class), $this);
        $entries = app(BooksCountry::class)->of($organization)->vatReturn()->manualEntries();

        return array_map(
            fn (): array => ['nullable', 'numeric', 'between:-999999999,999999999'],
            $entries,
        );
    }
}
