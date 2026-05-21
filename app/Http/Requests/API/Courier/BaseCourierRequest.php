<?php

namespace App\Http\Requests\API\Courier;

use Illuminate\Contracts\Validation\Validator;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Exceptions\HttpResponseException;

abstract class BaseCourierRequest extends FormRequest
{
    protected bool $mustBeJson = false;

    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        // ensure the request is JSON if required
        $this->ensureJsonRequest();
    }

    protected function failedValidation(Validator $validator): void
    {
        throw new HttpResponseException(
            response()->json([
                'success' => false,
                'message' => 'Validation failed.',
                'errors' => $validator->errors(),
            ], 422)
        );
    }

    private function ensureJsonRequest(): void
    {
        // if the request is not required to be JSON, return
        if (!$this->mustBeJson) {
            return;
        }

        // if the request is not JSON, throw an exception
        if (!$this->isJson()) {
            throw new HttpResponseException(
                response()->json([
                    'success' => false,
                    'message' => 'Request body must be JSON.',
                    'errors' => [
                        'content_type' => [
                            'The Content-Type header must be application/json.',
                        ],
                    ],
                ], 415)
            );
        }
    }
}
