<?php

namespace App\Imports;

use App\Models\Combo;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Import;
use Maatwebsite\Excel\Concerns\Importable;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;

class CombosImport implements Import, WithMultipleSheets
{
    use Importable;

    public int   $created     = 0;
    public int   $errorsCount = 0;
    public array $errors      = [];

    private string $batch;
    private object $sheet;

    public function __construct(private int $tenantId)
    {
        $this->batch = uniqid('combo_', true);
        $this->sheet = new class($this->tenantId, $this->batch) implements ToCollection, WithHeadingRow {
            public int   $created     = 0;
            public int   $errorsCount = 0;
            public array $errors      = [];

            public function __construct(private int $tenantId, private string $batch) {}

            public function collection(Collection $rows): void
            {
                $tmpRows = $rows->map(fn($row) => [
                    'import_batch' => $this->batch,
                    'tenant_id'    => $this->tenantId,
                    'nombre'       => trim($row['nombre'] ?? ''),
                    'descripcion'  => trim($row['descripcion'] ?? ''),
                    'precio'       => trim($row['precio'] ?? ''),
                    'estado'       => trim($row['estado'] ?? ''),
                    'productos'    => trim($row['producto'] ?? ''),
                    'cantidades'   => trim($row['cantidad'] ?? ''),
                    'error'        => null,
                    'created_at'   => now(),
                    'updated_at'   => now(),
                ])->toArray();

                if (empty($tmpRows)) return;

                DB::table('combo_imports')->insert($tmpRows);
                $this->process();
            }

            private function process(): void
            {
                $rows = DB::table('combo_imports')
                    ->where('import_batch', $this->batch)
                    ->get();

                foreach ($rows as $index => $row) {
                    $rowNumber = $index + 2;
                    $errors    = [];

                    if (empty($row->nombre)) {
                        $errors[] = "nombre es obligatorio";
                    }

                    if ($row->precio === '' || !is_numeric($row->precio)) {
                        $errors[] = "precio debe ser numerico";
                    }

                    if (!in_array($row->estado, ['0', '1'])) {
                        $errors[] = "estado debe ser 0 o 1";
                    }

                    if (empty($row->productos)) {
                        $errors[] = "producto es obligatorio";
                    }

                    if (empty($row->cantidades)) {
                        $errors[] = "cantidad es obligatorio";
                    }

                    $productos  = array_map('trim', explode(',', $row->productos ?? ''));
                    $cantidades = array_map('trim', explode(',', $row->cantidades ?? ''));

                    if (empty($errors) && count($productos) !== count($cantidades)) {
                        $errors[] = "la cantidad de productos no coincide con la cantidad de cantidades";
                    }

                    if (empty($errors)) {
                        foreach ($cantidades as $qty) {
                            if (!is_numeric($qty)) {
                                $errors[] = "todas las cantidades deben ser numericas";
                                break;
                            }
                        }
                    }

                    if (!empty($errors)) {
                        DB::table('combo_imports')
                            ->where('id', $row->id)
                            ->update(['error' => implode(', ', $errors)]);
                        $this->errorsCount++;
                        $this->errors[] = [
                            'fila'   => $rowNumber,
                            'nombre' => $row->nombre,
                            'error'  => implode(', ', $errors),
                        ];
                    } else {
                        $combo = Combo::create([
                            'tenant_id'   => $this->tenantId,
                            'name'        => $row->nombre,
                            'description' => $row->descripcion ?: null,
                            'price'       => (float) $row->precio,
                            'is_active'   => $row->estado === '1',
                        ]);

                        foreach ($productos as $i => $productName) {
                            $product = DB::table('products')
                                ->where('tenant_id', $this->tenantId)
                                ->where('name', $productName)
                                ->first();

                            if ($product) {
                                $combo->items()->create([
                                    'product_id' => $product->id,
                                    'quantity'   => (float) $cantidades[$i],
                                ]);
                            }
                        }

                        $this->created++;
                    }
                }

                DB::table('combo_imports')->where('import_batch', $this->batch)->delete();
            }
        };
    }

    public function sheets(): array
    {
        return [0 => $this->sheet];
    }

    public function getSheet(): object
    {
        return $this->sheet;
    }
}
