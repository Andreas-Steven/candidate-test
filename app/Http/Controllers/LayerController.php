<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreLayerRequest;
use App\Http\Requests\UpdateLayerRequest;
use App\Models\Layer;
use App\Models\Layup;
use App\Services\LayerService;

class LayerController extends Controller
{
    public function __construct(private LayerService $layerService)
    {
    }

    public function create(Layup $layup)
    {
        return view('layers.create', compact('layup'));
    }

    public function store(StoreLayerRequest $request, Layup $layup)
    {
        $this->layerService->createLayer(array_merge(
            $request->validated(),
            ['layup_id' => $layup->id]
        ));
        return redirect()->route('layups.show', $layup)->with('success', 'Layer created successfully.');
    }

    public function edit(Layup $layup, Layer $layer)
    {
        return view('layers.edit', compact('layup', 'layer'));
    }

    public function update(UpdateLayerRequest $request, Layup $layup, Layer $layer)
    {
        $this->layerService->updateLayer($layer, $request->validated());
        return redirect()->route('layups.show', $layup)->with('success', 'Layer updated successfully.');
    }

    public function destroy(Layup $layup, Layer $layer)
    {
        $this->layerService->deleteLayer($layer);
        return redirect()->route('layups.show', $layup)->with('success', 'Layer deleted successfully.');
    }
}
