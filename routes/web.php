<?php

use App\Http\Controllers\ImportController;
use App\Http\Controllers\LayerController;
use App\Http\Controllers\LayupController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SupplierController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard', [
        'totalSuppliers' => \App\Models\Supplier::count(),
        'totalLayups' => \App\Models\Layup::count(),
        'totalLayers' => \App\Models\Layer::count(),
        'recentSuppliers' => \App\Models\Supplier::latest()->limit(5)->get(),
    ]);
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('suppliers', SupplierController::class);
    Route::get('suppliers/{supplier}/export', [SupplierController::class, 'export'])->name('suppliers.export');

    Route::group(['prefix' => 'suppliers/{supplier}'], function () {
        Route::get('layups/create', [LayupController::class, 'create'])->name('suppliers.layups.create');
        Route::post('layups', [LayupController::class, 'store'])->name('suppliers.layups.store');
        Route::get('layups/{layup}/edit', [LayupController::class, 'edit'])->name('suppliers.layups.edit');
        Route::put('layups/{layup}', [LayupController::class, 'update'])->name('suppliers.layups.update');
        Route::delete('layups/{layup}', [LayupController::class, 'destroy'])->name('suppliers.layups.destroy');
        Route::get('import', [ImportController::class, 'create'])->name('suppliers.import.create');
        Route::post('import/detect-conflicts', [ImportController::class, 'detectConflicts'])->name('suppliers.import.detect');
        Route::post('import', [ImportController::class, 'store'])->name('suppliers.import.store');
    });

    Route::get('layups/{layup}', function (\App\Models\Layup $layup) {
        return view('layups.show', ['layup' => $layup]);
    })->name('layups.show');

    Route::group(['prefix' => 'layups/{layup}'], function () {
        Route::get('layers/create', [LayerController::class, 'create'])->name('layups.layers.create');
        Route::post('layers', [LayerController::class, 'store'])->name('layups.layers.store');
        Route::get('layers/{layer}/edit', [LayerController::class, 'edit'])->name('layups.layers.edit');
        Route::put('layers/{layer}', [LayerController::class, 'update'])->name('layups.layers.update');
        Route::delete('layers/{layer}', [LayerController::class, 'destroy'])->name('layups.layers.destroy');
    });
});

require __DIR__.'/auth.php';
