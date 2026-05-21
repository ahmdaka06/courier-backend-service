<?php

namespace App\DTOs;

use Illuminate\Foundation\Http\FormRequest;

final readonly class CourierData
{
    public function __construct(
        public ?string $code = null,
        public ?string $name = null,
        public ?string $phone = null,
        public ?string $email = null,
        public ?int $level = null,
        public ?bool $isActive = null,
        public ?string $address = null,
        private array $providedFields = [],
    ) {}

    public static function fromRequest(FormRequest $request): self
    {
        return self::fromArray($request->validated());
    }

    public static function fromArray(array $data): self
    {
        return new self(
            code: $data['code'] ?? null,
            name: $data['name'] ?? null,
            phone: $data['phone'] ?? null,
            email: $data['email'] ?? null,
            level: array_key_exists('level', $data) ? (int) $data['level'] : null,
            isActive: array_key_exists('is_active', $data) ? (bool) $data['is_active'] : null,
            address: $data['address'] ?? null,
            providedFields: array_keys($data),
        );
    }

    public function toArray(): array
    {
        $payload = [];

        if ($this->has('code')) {
            $payload['code'] = $this->code;
        }

        if ($this->has('name')) {
            $payload['name'] = $this->name;
        }

        if ($this->has('phone')) {
            $payload['phone'] = $this->phone;
        }

        if ($this->has('email')) {
            $payload['email'] = $this->email;
        }

        if ($this->has('level')) {
            $payload['level'] = $this->level;
        }

        if ($this->has('is_active')) {
            $payload['is_active'] = $this->isActive;
        }

        if ($this->has('address')) {
            $payload['address'] = $this->address;
        }

        return $payload;
    }

    private function has(string $field): bool
    {
        return in_array($field, $this->providedFields, true);
    }
}
