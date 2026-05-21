<?php

namespace App\DTOs;

use Illuminate\Http\Request;

final readonly class CourierData
{
    public function __construct(
        public ?string $code,
        public ?string $name,
        public ?string $phone,
        public ?string $email,
        public ?int $level,
        public ?bool $isActive,
        public ?string $address
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            code: $request->input('code'),
            name: $request->input('name'),
            phone: $request->input('phone'),
            email: $request->input('email'),
            level: $request->filled('level') ? (int) $request->input('level') : null,
            isActive: $request->has('is_active') ? $request->boolean('is_active') : null,
            address: $request->input('address')
        );
    }

    public function toArray(): array
    {
        return [
            'code' => $this->code,
            'name' => $this->name,
            'phone' => $this->phone,
            'email' => $this->email,
            'level' => $this->level,
            'is_active' => $this->isActive,
            'address' => $this->address
        ];
    }
}
