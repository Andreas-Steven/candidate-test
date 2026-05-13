<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayupRequest;
use App\Http\Requests\UpdateLayupRequest;
use App\Models\Layup;
use App\Models\Supplier;
use App\Services\LayupService;
use Illuminate\Http\Request;

class LayupController extends Controller
{
    public function __construct(private LayupService $layupService)
    {
    }

    public function create(Supplier $supplier)
    {
        return view('layups.create', compact('supplier'));
    }

    public function store(StoreLayupRequest $request, Supplier $supplier)
    {
        $this->layupService->createLayup(array_merge(
            $request->validated(),
            ['supplier_id' => $supplier->id]
        ));
        return redirect()->route('suppliers.show', $supplier)->with('success', 'Layup created successfully.');
    }

    public function edit(Supplier $supplier, Layup $layup)
    {
        return view('layups.edit', compact('supplier', 'layup'));
    }

    public function update(UpdateLayupRequest $request, Supplier $supplier, Layup $layup)
    {
        $this->layupService->updateLayup($layup, $request->validated());
        return redirect()->route('suppliers.show', $supplier)->with('success', 'Layup updated successfully.');
    }

    public function destroy(Supplier $supplier, Layup $layup)
    {
        $this->layupService->deleteLayup($layup);
        return redirect()->route('suppliers.show', $supplier)->with('success', 'Layup deleted successfully.');
    }
}
