<?php

namespace App\Http\Controllers;

use App\Http\Requests\ImportSupplierRequest;
use App\Models\Supplier;
use App\Services\ImportSupplierService;
use Illuminate\Http\Request;

class ImportController extends Controller
{
    public function __construct(private ImportSupplierService $importService)
    {
    }

    public function create(Supplier $supplier)
    {
        return view('import.create', compact('supplier'));
    }

    public function detectConflicts(Request $request, Supplier $supplier)
    {
        $file = $request->file('file');
        $data = json_decode(file_get_contents($file->getRealPath()), true);

        if (!$data || !isset($data['supplier'], $data['layups'])) {
            return response()->json(['error' => 'Invalid JSON structure'], 400);
        }

        $conflicts = $this->importService->detectConflicts($data);

        return response()->json([
            'conflicts' => $conflicts,
            'hasConflicts' => !empty($conflicts),
        ]);
    }

    public function store(ImportSupplierRequest $request, Supplier $supplier)
    {
        $file = $request->file('file');
        $data = json_decode(file_get_contents($file->getRealPath()), true);

        if (!$data || !isset($data['supplier'], $data['layups'])) {
            return back()->withErrors(['file' => 'Invalid JSON structure']);
        }

        $this->importService->import($data, $request->input('strategy', 'skip'));

        return redirect()->route('suppliers.show', $supplier)->with('success', 'Supplier data imported successfully.');
    }
}
