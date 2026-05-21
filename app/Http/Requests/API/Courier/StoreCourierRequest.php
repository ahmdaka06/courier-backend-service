<?php

namespace App\Http\Requests\API\Courier;

class StoreCourierRequest extends BaseCourierRequest
{
    protected bool $mustBeJson = true;

    public function rules(): array
    {
        return [
            'code' => [
                'required',
                'string',
                'max:50',
                'unique:couriers,code',
            ],
            'name' => [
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
                'unique:couriers,email',
            ],
            'level' => [
                'required',
                'integer',
                'min:1',
                'max:5',
            ],
            'is_active' => [
                'nullable',
                'boolean',
            ]
        ];
    }

}
