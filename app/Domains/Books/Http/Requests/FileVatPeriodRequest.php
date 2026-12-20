<?php

declare(strict_types=1);

namespace App\Domains\Books\Http\Requests;

class FileVatPeriodRequest extends DraftVatReturnRequest
{
    /** @return array<string, mixed> */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'filed_on' => ['required', 'date'],
        ];
    }
}
