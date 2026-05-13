<?php

namespace Tests\Feature;

use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

class ImportSupplierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_import_form()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.import.create', $supplier));

        $response->assertStatus(200);
        $response->assertViewIs('import.create');
    }

    public function test_can_detect_conflicts()
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);

        $jsonData = [
            'supplier' => ['name' => 'Test Supplier'],
            'layups' => [
                [
                    'name' => 'Test Layup',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 45.0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($jsonData));

        $response = $this->post(route('suppliers.import.detect', $supplier), [
            'file' => $file,
        ]);

        $response->assertStatus(200);
        $response->assertJsonStructure(['conflicts', 'hasConflicts']);
    }

    public function test_can_import_new_supplier_data()
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);

        $jsonData = [
            'supplier' => ['name' => 'Test Supplier'],
            'layups' => [
                [
                    'name' => 'New Layup',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 45.0],
                        ['layer_order' => 2, 'thickness' => 20.0, 'width' => 100.0, 'angle' => 90.0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($jsonData));

        $response = $this->post(route('suppliers.import.store', $supplier), [
            'file' => $file,
            'strategy' => 'skip',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseHas('clt_layups', ['name' => 'New Layup']);
    }

    public function test_can_import_with_skip_strategy()
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);

        $jsonData = [
            'supplier' => ['name' => 'Test Supplier'],
            'layups' => [
                [
                    'name' => 'Test Layup',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 999.0, 'width' => 999.0, 'angle' => 999.0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($jsonData));

        $this->post(route('suppliers.import.store', $supplier), [
            'file' => $file,
            'strategy' => 'skip',
        ]);

        $this->assertDatabaseMissing('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 999.00,
        ]);
    }

    public function test_can_import_with_overwrite_strategy()
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);

        $jsonData = [
            'supplier' => ['name' => 'Test Supplier'],
            'layups' => [
                [
                    'name' => 'Test Layup',
                    'layers' => [
                        ['layer_order' => 1, 'thickness' => 999.0, 'width' => 999.0, 'angle' => 999.0],
                    ],
                ],
            ],
        ];

        $file = UploadedFile::fake()->createWithContent('import.json', json_encode($jsonData));

        $this->post(route('suppliers.import.store', $supplier), [
            'file' => $file,
            'strategy' => 'overwrite',
        ]);

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 999.00,
        ]);
    }
}
