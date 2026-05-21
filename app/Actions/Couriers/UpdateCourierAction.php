<?php

namespace App\Actions\Couriers;

use App\DTOs\CourierData;
use App\Models\Courier;
use App\Repositories\CourierRepository;

class UpdateCourierAction
{
    public function __construct(
        private readonly CourierRepository $courierRepository
    ) {}

    public function execute(Courier $courier, CourierData $data): Courier
    {
        return $this->courierRepository->update($courier, $data);
    }
}
