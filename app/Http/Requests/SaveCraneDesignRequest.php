<?php

declare(strict_types=1);

namespace App\Http\Requests;

class SaveCraneDesignRequest extends CraneDimensionsRequest
{
    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            ...parent::rules(),
            'title' => ['required', 'string', 'max:255'],
        ];
    }
}
