<?php

namespace App\Imports;

use App\Models\InventoryDetail;
use App\Models\IngredientImport;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Collection;

class IngredientsImport implements ToCollection, WithHeadingRow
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

            $importRow = IngredientImport::create([
                'tenant_id'     => $this->tenantId,
                'row'           => $rowNum,
                'name'          => $row['name'] ?? null,
                'sku'           => $row['sku'] ?? null,
                'unit'          => $row['unit'] ?? null,
                'cost'          => is_numeric($row['cost'] ?? null) ? $row['cost'] : null,
                'is_active'     => isset($row['is_active']) ? (bool) $row['is_active'] : true,
                'status'        => $errors ? 'error' : 'pending',
                'error_message' => $errors ? implode(', ', $errors) : null,
            ]);

            if (!$errors) {
                $exists = InventoryDetail::where('tenant_id', $this->tenantId)
                    ->where('sku', $row['sku'])
                    ->exists();

                if ($exists) {
                    $importRow->update(['status' => 'error', 'error_message' => 'SKU duplicado']);
                } else {
                    InventoryDetail::create([
                        'tenant_id' => $this->tenantId,
                        'name'      => $row['name'],
                        'sku'       => $row['sku'],
                        'unit'      => $row['unit'],
                        'cost'      => $row['cost'] ?? 0,
                        'is_active' => isset($row['is_active']) ? (bool) $row['is_active'] : true,
                    ]);
                    $importRow->update(['status' => 'success']);
                }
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
        if (empty($row['name']))           $errors[] = 'name es requerido';
        if (empty($row['sku']))            $errors[] = 'sku es requerido';
        if (empty($row['unit']))           $errors[] = 'unit es requerido';
        if (!is_numeric($row['cost'] ?? null) && !empty($row['cost'])) $errors[] = 'cost debe ser numérico';
        return $errors;
    }

    public function getResults(): array
    {
        return $this->results;
    }
}
