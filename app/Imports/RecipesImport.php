<?php

namespace App\Imports;

use App\Models\Recipe;
use App\Models\RecipeImport;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class RecipesImport implements ToCollection, WithHeadingRow
{
    private int $tenantId;
    private array $results = [];

    public function __construct(int $tenantId)
    {
        $this->tenantId = $tenantId;
    }

    public function collection(Collection $rows): void
    {
        foreach ($rows as $index => $row) {
            $rowNum = $index + 2;
            $errors = $this->validate($row);

            $importRow = RecipeImport::create([
                'tenant_id'     => $this->tenantId,
                'row'           => $rowNum,
                'name'          => $row['name'] ?? null,
                'description'   => $row['description'] ?? null,
                'is_active'     => isset($row['is_active']) ? (bool) $row['is_active'] : true,
                'status'        => $errors ? 'error' : 'pending',
                'error_message' => $errors ? implode(', ', $errors) : null,
            ]);

            if (!$errors) {
                Recipe::create([
                    'tenant_id'   => $this->tenantId,
                    'name'        => $row['name'],
                    'description' => $row['description'] ?? null,
                    'is_active'   => isset($row['is_active']) ? (bool) $row['is_active'] : true,
                ]);
                $importRow->update(['status' => 'success']);
            }

            $this->results[] = [
                'row'    => $rowNum,
                'status' => $importRow->fresh()->status,
                'errors' => $errors,
            ];
        }
    }

    private function validate(mixed $row): array
    {
        $errors = [];
        if (empty($row['name'])) $errors[] = 'name es requerido';
        return $errors;
    }

    public function getResults(): array
    {
        return $this->results;
    }
}
