<?php

namespace App\Http\Controllers\Api\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\POS\AddOrderItemRequest;
use App\Http\Requests\POS\PatchOrderRequest;
use App\Http\Requests\POS\StoreOrderRequest;
use App\Http\Requests\POS\UpdateOrderRequest;
use App\Services\POS\OrderService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    public function __construct(private OrderService $service) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->service->getAll($request->all()));
    }

    public function show($orderId): JsonResponse
    {
        return response()->json($this->service->getById((int) $orderId));
    }

    public function store(StoreOrderRequest $request): JsonResponse
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function update(UpdateOrderRequest $request, $orderId): JsonResponse
    {
        return response()->json($this->service->update((int) $orderId, $request->validated()));
    }

    public function patch(PatchOrderRequest $request, $orderId): JsonResponse
    {
        return response()->json($this->service->patch((int) $orderId, $request->field, $request->value));
    }

    public function destroy($orderId): JsonResponse
    {
        $this->service->delete((int) $orderId);
        return response()->json(null, 204);
    }

    public function addItem(AddOrderItemRequest $request, $orderId): JsonResponse
    {
        \Illuminate\Support\Facades\Log::info('controller addItem', ['orderId_raw' => $orderId, 'route_params' => $request->route()->parameters()]);
        return response()->json($this->service->addItem((int) $orderId, $request->validated()), 201);
    }
}
