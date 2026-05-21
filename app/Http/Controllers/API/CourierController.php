<?php

namespace App\Http\Controllers\API;

use App\Actions\Couriers\CreateCourierAction;
use App\Actions\Couriers\DeleteCourierAction;
use App\Actions\Couriers\DeleteCourierImageAction;
use App\Actions\Couriers\ListCouriersAction;
use App\Actions\Couriers\UpdateCourierAction;
use App\Actions\Couriers\UploadCourierImageAction;
use App\DTOs\CourierData;
use App\Http\Controllers\Controller;
use App\Http\Requests\API\Courier\StoreCourierRequest;
use App\Http\Requests\API\Courier\UpdateCourierRequest;
use App\Http\Requests\API\Courier\UploadCourierImageRequest;
use App\Http\Resources\CourierResource;
use App\Models\Courier;
use App\Traits\CanResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class CourierController extends Controller
{
    use CanResponse;

    public function index(
        Request $request,
        ListCouriersAction $action
    ): JsonResponse {
        $perPage = min(max($request->integer('per_page', 15), 1), 100); // set min and max per_page

        $couriers = $action->execute([
            'search' => $request->query('search'),
            'level' => $request->query('level'),
            'sort' => $request->query('sort', 'name'),
            'direction' => $request->query('direction', 'asc'),
            'per_page' => $perPage,
        ]);

        return $this->successResponse(
            data: CourierResource::collection($couriers->getCollection()),
            message: 'Courier list retrieved successfully.',
            meta: [
                'current_page' => $couriers->currentPage(),
                'per_page' => $couriers->perPage(),
                'total' => $couriers->total(),
                'last_page' => $couriers->lastPage(),
            ]
        );
    }

    public function store(
        StoreCourierRequest $request,
        CreateCourierAction $action
    ): JsonResponse {
        $courier = $action->execute(
            CourierData::fromRequest($request)
        );

        return $this->successResponse(
            data: new CourierResource($courier),
            message: 'Courier created successfully.',
            status: 201
        );
    }

    public function show(Courier $courier): JsonResponse
    {
        $courier->load('image');

        return $this->successResponse(
            data: new CourierResource($courier),
            message: 'Courier detail retrieved successfully.'
        );
    }

    public function update(
        UpdateCourierRequest $request,
        Courier $courier,
        UpdateCourierAction $action
    ): JsonResponse {
        $courier = $action->execute(
            courier: $courier,
            data: CourierData::fromRequest($request)
        );

        $courier->load('image');

        return $this->successResponse(
            data: new CourierResource($courier),
            message: 'Courier updated successfully.'
        );
    }

    public function destroy(
        Courier $courier,
        DeleteCourierAction $action
    ): JsonResponse {
        $action->execute($courier);

        return $this->successResponse(
            data: null,
            message: 'Courier deleted successfully.'
        );
    }

    public function uploadImage(
        UploadCourierImageRequest $request,
        Courier $courier,
        UploadCourierImageAction $action
    ): JsonResponse {
        $action->execute(
            courier: $courier,
            image: $request->file('image')
        );

        $courier->load('image');

        return $this->successResponse(
            data: new CourierResource($courier),
            message: 'Courier image uploaded successfully.'
        );
    }

    public function deleteImage(
        Courier $courier,
        DeleteCourierImageAction $action
    ): JsonResponse {
        $deleted = $action->execute($courier);

        if (! $deleted) {
            return $this->errorResponse(
                message: 'Courier image not found.',
                status: 404
            );
        }

        $courier->load('image');

        return $this->successResponse(
            data: new CourierResource($courier),
            message: 'Courier image deleted successfully.'
        );
    }
}
