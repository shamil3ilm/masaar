<?php

declare(strict_types=1);

namespace App\Domains\Licensing\Http\Requests;

use App\Domains\Platform\Approvals\Approvals;
use App\Http\Responses\ApiResponse;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

class UpdateLicenseLimitsRequest extends FormRequest
{
    public function authorize(): bool
    {
        if (app(Approvals::class)->holds('licences.allowances', $this->user())) {
            throw new HttpResponseException(
                ApiResponse::error(__('This change waits for approval. Ask for it in the admin console, where the approvers see it.'), 409)
            );
        }

        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'invoices_per_month' => 'sometimes|integer|min:-1|max:4294967295',
            'calls_per_day' => 'sometimes|integer|min:-1|max:4294967295',
            'calls_per_min' => 'sometimes|integer|min:1',
            'max_organizations' => 'sometimes|integer|min:-1|max:4294967295',
        ];
    }
}
