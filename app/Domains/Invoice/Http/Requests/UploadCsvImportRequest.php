<?php

declare(strict_types=1);

namespace App\Domains\Invoice\Http\Requests;

use App\Domains\Invoice\Imports\ImportColumns;
use App\Domains\Organization\Http\Concerns\ResolvesPortalOrganization;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UploadCsvImportRequest extends FormRequest
{
    use ResolvesPortalOrganization;

    public function authorize(): bool
    {
        $this->portalOrganizationId($this);

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'kind' => ['required', Rule::in(ImportColumns::KINDS)],
            'file' => ['required', 'file', 'max:'.(int) config('imports.max_kilobytes')],
        ];
    }
}
