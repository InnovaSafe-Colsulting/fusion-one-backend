<?php

namespace App\Http\Controllers\Api\Products;

use App\Context\TenantContext;
use App\Exports\RecipesTemplateExport;
use App\Http\Controllers\Controller;
use App\Http\Requests\Products\StoreRecipeRequest;
use App\Http\Requests\Products\UpdateRecipeRequest;
use App\Imports\RecipesImport;
use App\Services\Products\RecipeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Throwable;

class RecipeController extends Controller
{
    public function __construct(
        private RecipeService $service,
        private TenantContext $tenantContext,
    ) {}

    public function template(): BinaryFileResponse
    {
        return Excel::download(new RecipesTemplateExport(), 'recetas_template.xlsx');
    }

    public function import(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file|mimes:xlsx,xls,csv|max:5120',
        ], [
            'file.required' => 'El archivo es requerido',
            'file.mimes'    => 'Solo se permiten archivos Excel (.xlsx, .xls) o CSV',
            'file.max'      => 'El archivo no debe superar 5MB',
        ]);

        try {
            $import = new RecipesImport($this->tenantContext->getTenantId());
            Excel::import($import, $request->file('file'));
            $results = $import->getResults();
            $success = collect($results)->where('status', 'success')->count();
            $errors  = collect($results)->where('status', 'error')->count();

            return response()->json([
                'message' => "Importación completada: {$success} exitosos, {$errors} con errores",
                'total'   => count($results),
                'success' => $success,
                'errors'  => $errors,
                'rows'    => $results,
            ]);
        } catch (Throwable $e) {
            return response()->json(['message' => 'Error al procesar el archivo', 'error' => $e->getMessage()], 500);
        }
    }

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->service->getAll($request->all()));
    }

    public function show(int $id): JsonResponse
    {
        return response()->json($this->service->getById($id));
    }

    public function store(StoreRecipeRequest $request): JsonResponse
    {
        try {
            return response()->json($this->service->create($request->validated()), 201);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function update(UpdateRecipeRequest $request, int $id): JsonResponse
    {
        try {
            return response()->json($this->service->update($id, $request->validated()));
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function toggleStatus(int $id): JsonResponse
    {
        try {
            return response()->json($this->service->updateStatus($id));
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }

    public function destroy(int $id): JsonResponse
    {
        try {
            $this->service->delete($id);
            return response()->json(null, 204);
        } catch (Throwable $e) {
            return response()->json(['message' => $e->getMessage()], 500);
        }
    }
}
