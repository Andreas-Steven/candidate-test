<?php

namespace App\Services;

use App\Models\Supplier;

class ExportSupplierService
{
    public function export(Supplier $supplier): array
    {
        return [
            'supplier' => [
                'id' => $supplier->id,
                'name' => $supplier->name,
            ],
            'layups' => $supplier->layups->map(function ($layup) {
                return [
                    'name' => $layup->name,
                    'layers' => $layup->layers->map(function ($layer) {
                        return [
                            'layer_order' => $layer->layer_order,
                            'thickness' => (float) $layer->thickness,
                            'width' => (float) $layer->width,
                            'angle' => (float) $layer->angle,
                        ];
                    })->toArray(),
                ];
            })->toArray(),
        ];
    }
}
