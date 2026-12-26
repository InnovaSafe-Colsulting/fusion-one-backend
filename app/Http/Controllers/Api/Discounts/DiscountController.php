<?php

namespace App\Http\Controllers\Api\Discounts;

use App\Http\Controllers\Controller;
use App\Http\Requests\Discounts\DeleteDiscountRequest;
use App\Http\Requests\Discounts\StoreDiscountRequest;
use App\Http\Requests\Discounts\UpdateDiscountRequest;
use App\Http\Resources\Discounts\DiscountResource;
use App\Services\Discounts\DiscountService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class DiscountController extends Controller
{
    public function __construct(private DiscountService $service) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json(DiscountResource::collection($this->service->getAll($request->all())));
    }

    public function active(Request $request): JsonResponse
    {
        return response()->json(DiscountResource::collection($this->service->getActive($request->all())));
    }

    public function activeById(int $id): JsonResponse
    {
        return response()->json(new DiscountResource($this->service->getActiveById($id)));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json(new DiscountResource($this->service->getById($id)));
    }

    public function store(StoreDiscountRequest $request): JsonResponse
    {
        return response()->json(new DiscountResource($this->service->create($request->validated())), 201);
    }

    public function update(UpdateDiscountRequest $request, int $id): JsonResponse
    {
        return response()->json(new DiscountResource($this->service->update($id, $request->validated())));
    }

    public function toggleStatus(int $id): JsonResponse
    {
        return response()->json(new DiscountResource($this->service->updateStatus($id)));
    }

    public function destroy(DeleteDiscountRequest $request, int $id): JsonResponse
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
