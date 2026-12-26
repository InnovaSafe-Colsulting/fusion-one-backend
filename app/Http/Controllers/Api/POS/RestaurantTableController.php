<?php

namespace App\Http\Controllers\Api\POS;

use App\Http\Controllers\Controller;
use App\Http\Requests\POS\MergeTableRequest;
use App\Http\Requests\POS\StoreRestaurantTableRequest;
use App\Http\Requests\POS\TransferTableRequest;
use App\Http\Requests\POS\UpdateRestaurantTableRequest;
use App\Services\POS\RestaurantTableService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Tymon\JWTAuth\Facades\JWTAuth;

class RestaurantTableController extends Controller
{
    public function __construct(private RestaurantTableService $service) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->service->getAll($request->all()));
    }

    public function active(): JsonResponse
    {
        return response()->json($this->service->getActive());
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->service->getById($id));
    }

    public function store(StoreRestaurantTableRequest $request): JsonResponse
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function update(UpdateRestaurantTableRequest $request, int $id): JsonResponse
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }

    public function status(int $id): JsonResponse
    {
        return response()->json($this->service->tableStatus($id));
    }

    public function activeOrder(int $id): JsonResponse
    {
        $order = $this->service->activeOrder($id);
        return response()->json($order);
    }

    public function openOrder(Request $request, int $id): JsonResponse
    {
        $payload = JWTAuth::parseToken()->getPayload();
        $data    = array_merge($request->all(), ['user_id' => $payload->get('sub')]);
        return response()->json($this->service->openOrder($id, $data), 201);
    }

    public function transfer(TransferTableRequest $request, int $id): JsonResponse
    {
        return response()->json($this->service->transferOrder($id, $request->validated()['target_table_id']));
    }

    public function merge(MergeTableRequest $request, int $id): JsonResponse
    {
        return response()->json($this->service->mergeOrders($id, $request->validated()['source_table_id']));
    }

    public function close(int $id): JsonResponse
    {
        return response()->json($this->service->closeOrder($id));
    }
}
