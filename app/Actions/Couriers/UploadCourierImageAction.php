<?php

namespace App\Actions\Couriers;

use App\Models\Courier;
use App\Models\Image;
use App\Repositories\ImageRepository;
use Illuminate\Http\UploadedFile;

class UploadCourierImageAction
{
    public function __construct(
        private readonly ImageRepository $imageRepository
    ) {}

    public function execute(Courier $courier, UploadedFile $image): Image
    {
        return $this->imageRepository->uploadImage(
            model: $courier,
            file: $image,
            directory: 'couriers'
        );
    }
}
