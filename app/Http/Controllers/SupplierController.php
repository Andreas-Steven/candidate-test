<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreSupplierRequest;
use App\Http\Requests\UpdateSupplierRequest;
use App\Models\Supplier;
use App\Services\ExportSupplierService;
use App\Services\SupplierService;
use Illuminate\Http\Request;

class SupplierController extends Controller
{
    public function __construct(
        private SupplierService $supplierService,
        private ExportSupplierService $exportService,
    ) {
    }

    public function index(Request $request)
    {
        $query = $request->input('search', '');
        $suppliers = $query
            ? $this->supplierService->searchSuppliers($query)
            : $this->supplierService->getAllSuppliers();

        return view('suppliers.index', compact('suppliers', 'query'));
    }

    public function create()
    {
        return view('suppliers.create');
    }

    public function store(StoreSupplierRequest $request)
    {
        $this->supplierService->createSupplier($request->validated());
        return redirect()->route('suppliers.index')->with('success', 'Supplier created successfully.');
    }

    public function show(Supplier $supplier)
    {
        $supplier->load('layups.layers');
        return view('suppliers.show', compact('supplier'));
    }

    public function edit(Supplier $supplier)
    {
        return view('suppliers.edit', compact('supplier'));
    }

    public function update(UpdateSupplierRequest $request, Supplier $supplier)
    {
        $this->supplierService->updateSupplier($supplier, $request->validated());
        return redirect()->route('suppliers.show', $supplier)->with('success', 'Supplier updated successfully.');
    }

    public function destroy(Supplier $supplier)
    {
        $this->supplierService->deleteSupplier($supplier);
        return redirect()->route('suppliers.index')->with('success', 'Supplier deleted successfully.');
    }

    public function export(Supplier $supplier)
    {
        $data = $this->exportService->export($supplier);
        return response()->json($data, 200, [], JSON_PRETTY_PRINT)
            ->header('Content-Disposition', 'attachment; filename="supplier_' . $supplier->id . '.json"');
    }
}
