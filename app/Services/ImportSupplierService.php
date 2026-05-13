<?php

namespace App\Services;

use App\Models\Supplier;
use Illuminate\Support\Facades\DB;

class ImportSupplierService
{
    public function __construct(
        private ConflictResolverService $conflictResolver,
        private SupplierService $supplierService,
        private LayupService $layupService,
    ) {
    }

    public function detectConflicts(array $data): array
    {
        $supplier = Supplier::where('name', $data['supplier']['name'])->first();
        if (!$supplier) {
            return [];
        }

        $conflicts = [];
        foreach ($data['layups'] as $layupData) {
            $layup = $supplier->layups()->where('name', $layupData['name'])->first();
            if ($layup) {
                $layupConflicts = $this->conflictResolver->detectConflicts($layup, $layupData['layers']);
                if (!empty($layupConflicts)) {
                    $conflicts[] = [
                        'layup_name' => $layupData['name'],
                        'conflicts' => $layupConflicts,
                    ];
                }
            }
        }

        return $conflicts;
    }

    public function import(array $data, string $strategy = 'skip'): void
    {
        DB::transaction(function () use ($data, $strategy) {
            $supplier = Supplier::where('name', $data['supplier']['name'])->first();
            if (!$supplier) {
                $supplier = $this->supplierService->createSupplier([
                    'name' => $data['supplier']['name'],
                ]);
            }

            foreach ($data['layups'] as $layupData) {
                $layup = $supplier->layups()->where('name', $layupData['name'])->first();
                if (!$layup) {
                    $layup = $this->layupService->createLayup([
                        'supplier_id' => $supplier->id,
                        'name' => $layupData['name'],
                    ]);
                }

                $this->conflictResolver->resolveConflicts($layup, $layupData['layers'], $strategy);
            }
        });
    }
}
