<?php

declare(strict_types=1);

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

abstract class CraneDimensionsRequest extends FormRequest
{
    protected const float MAX_SINGLE_GIRDER_CAPACITY_TONNES = 10.0;

    protected const float MAX_HEAVY_CAPACITY_SPAN_METERS = 18.0;

    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the shared validation rules for crane dimensions.
     *
     * @return array<string, array<int, string>>
     */
    public function rules(): array
    {
        return [
            'capacity_tonnes' => ['required', 'numeric', 'min:1', 'max:15'],
            'span_meters' => ['required', 'numeric', 'min:6', 'max:22'],
            'lifting_height_meters' => ['required', 'numeric', 'min:3', 'max:12'],
        ];
    }

    /**
     * Get the "after" validation callables for the request.
     *
     * @return array<int, callable(Validator): void>
     */
    public function after(): array
    {
        return [
            function (Validator $validator): void {
                if ($validator->errors()->hasAny(['capacity_tonnes', 'span_meters'])) {
                    return;
                }

                if (
                    is_numeric($this->input('capacity_tonnes'))
                    && is_numeric($this->input('span_meters'))
                    && $this->float('capacity_tonnes') > self::MAX_SINGLE_GIRDER_CAPACITY_TONNES
                    && $this->float('span_meters') > self::MAX_HEAVY_CAPACITY_SPAN_METERS
                ) {
                    $validator->errors()->add(
                        'span_meters',
                        'Loads above 10 tonnes across spans over 18 m exceed typical single-girder limits. Please reduce span/capacity.'
                    );
                }
            },
        ];
    }
}
