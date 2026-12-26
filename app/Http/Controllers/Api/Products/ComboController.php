<?php

namespace App\Http\Controllers\Api\Products;

use App\Exports\CombosTemplateExport;
use App\Imports\CombosImport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Products\StoreComboRequest;
use App\Http\Requests\Products\UpdateComboRequest;
use App\Services\Products\ComboService;
use App\Context\TenantContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;

class ComboController extends Controller
{
    public function __construct(private ComboService $service, private TenantContext $tenantContext) {}

    public function template(): \Symfony\Component\HttpFoundation\BinaryFileResponse
    {
        return Excel::download(new CombosTemplateExport($this->tenantContext->getTenantId()), 'combos_template.xlsx');
    }

    public function import(Request $request): JsonResponse
    {
        $request->validate(['file' => 'required|file|mimes:xlsx,xls,csv']);

        $import = new CombosImport($this->tenantContext->getTenantId());
        Excel::import($import, $request->file('file'));
        $sheet = $import->getSheet();

        return response()->json([
            'created'      => $sheet->created,
            'errors_count' => $sheet->errorsCount,
            'errors'       => $sheet->errors,
        ]);
    }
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

    public function store(StoreComboRequest $request): JsonResponse
    {
        return response()->json($this->service->create($request->validated()), 201);
    }

    public function update(UpdateComboRequest $request, int $id): JsonResponse
    {
        return response()->json($this->service->update($id, $request->validated()));
    }

    public function toggleStatus(int $id): JsonResponse
    {
        return response()->json($this->service->updateStatus($id));
    }

    public function destroy(int $id): JsonResponse
    {
        $this->service->delete($id);
        return response()->json(null, 204);
    }
}
