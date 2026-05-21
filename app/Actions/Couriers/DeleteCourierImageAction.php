<?php

namespace App\Actions\Couriers;

use App\Models\Courier;
use App\Repositories\ImageRepository;

class DeleteCourierImageAction
{
    public function __construct(
        private readonly ImageRepository $imageRepository
    ) {}

    public function execute(Courier $courier): bool
    {
        return $this->imageRepository->deleteImage($courier);
    }
}
