<?php

namespace App\Http\Requests\API\Courier;

class UploadCourierImageRequest extends BaseCourierRequest
{
    protected bool $mustBeJson = false;

    public function rules(): array
    {
        return [
            'image' => [
                'required',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ]
        ];
    }
}
