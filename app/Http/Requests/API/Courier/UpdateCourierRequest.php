<?php

namespace App\Http\Requests\API\Courier;

use Illuminate\Validation\Rule;

class UpdateCourierRequest extends BaseCourierRequest
{
    protected bool $mustBeJson = true;

    public function rules(): array
    {
        $courierId = $this->route('courier')?->id ?? $this->route('courier');

        return [
            'code' => [
                'sometimes',
                'required',
                'string',
                'max:50',
                Rule::unique('couriers', 'code')->ignore($courierId),
            ],
            'name' => [
                'sometimes',
                'required',
                'string',
                'max:150',
            ],
            'phone' => [
                'nullable',
                'string',
                'max:30',
            ],
            'email' => [
                'nullable',
                'email',
                'max:150',
                Rule::unique('couriers', 'email')->ignore($courierId),
            ],
            'level' => [
                'sometimes',
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ],
            'address' => [
                'nullable',
                'string',
                'max:1000',
            ]
        ];
    }
}
