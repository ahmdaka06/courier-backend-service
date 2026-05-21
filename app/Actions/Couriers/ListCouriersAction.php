<?php

namespace App\Actions\Couriers;

use App\Repositories\CourierRepository;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;

class ListCouriersAction
{
    public function __construct(
        private readonly CourierRepository $courierRepository
    ) {}

    public function execute(array $filters = []): LengthAwarePaginator
    {
        return $this->courierRepository->paginate($filters);
    }
}
