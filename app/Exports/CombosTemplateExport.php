<?php

namespace App\Exports;

use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\Export;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithColumnFormatting;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMultipleSheets;
use Maatwebsite\Excel\Concerns\WithTitle;
use PhpOffice\PhpSpreadsheet\Style\NumberFormat;

class CombosTemplateExport implements Export, WithMultipleSheets
{
    use Exportable;

    public function __construct(private int $tenantId) {}

    public function sheets(): array
    {
        $tenantId = $this->tenantId;

        return [
            new class implements FromArray, WithHeadings, WithTitle, WithColumnFormatting {
                public function title(): string { return 'Combos'; }

                public function headings(): array
                {
                    return ['nombre', 'descripcion', 'precio', 'estado', 'producto', 'cantidad'];
                }

                public function array(): array
                {
                    return [
                        ['Cubeta de Cerveza', 'Cubeta de 10 cervezas', 25000, 1, 'Corona', '1'],
                    ];
                }

                public function columnFormats(): array
                {
                    return [
                        'E' => NumberFormat::FORMAT_TEXT,
                        'F' => NumberFormat::FORMAT_TEXT,
                    ];
                }
            },
            new class($tenantId) implements FromArray, WithHeadings, WithTitle {
                public function __construct(private int $tenantId) {}
                public function title(): string { return 'Productos'; }

                public function headings(): array
                {
                    return ['nombre'];
                }

                public function array(): array
                {
                    return DB::table('products')
                        ->where('tenant_id', $this->tenantId)
                        ->where('is_active', true)
                        ->orderBy('name')
                        ->pluck('name')
                        ->map(fn($name) => [$name])
                        ->toArray();
                }
            },
            new class implements FromArray, WithHeadings, WithTitle {
                public function title(): string { return 'Instrucciones'; }

                public function headings(): array
                {
                    return ['Campo', 'descripcion'];
                }

                public function array(): array
                {
                    return [
                        ['nombre', 'Este campo lo llenaras con el nombre del combo'],
                        ['descripcion', 'Este campo es para hacer una descripcion detallada del combo'],
                        ['precio', 'Este campo es para agregar el valor o precio del combo'],
                        ['estado', 'Este campo es un estado del combo, para dejarlo activo coloca 1 inactivo es 0'],
                        ['producto', 'Aca colocaras los productos separados por coma (,)'],
                        ['cantidad', 'Aca puedes agregar las cantidades en el mismo orden de los productos, separados por coma (,)'],
                    ];
                }
            },
        ];
    }
}
