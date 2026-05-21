<?php

namespace App\Actions\Couriers;

use App\DTOs\CourierData;
use App\Models\Courier;
use App\Repositories\CourierRepository;

class CreateCourierAction
{
    public function __construct(
        private readonly CourierRepository $courierRepository
    ) {}

    public function execute(CourierData $data): Courier
    {
        return $this->courierRepository->create($data)->load('image');
    }
}
