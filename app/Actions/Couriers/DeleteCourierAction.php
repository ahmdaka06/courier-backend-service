<?php

namespace App\Actions\Couriers;

use App\Models\Courier;
use App\Repositories\CourierRepository;

class DeleteCourierAction
{
    public function __construct(
        private readonly CourierRepository $courierRepository
    ) {}

    public function execute(Courier $courier): bool
    {
        return $this->courierRepository->delete($courier);
    }
}
