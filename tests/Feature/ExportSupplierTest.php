<?php

namespace Tests\Feature;

use App\Models\Layer;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExportSupplierTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_export_supplier_with_layups_and_layers()
    {
        $supplier = Supplier::factory()->create(['name' => 'Test Supplier']);
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 45.0]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 2, 'thickness' => 20.0, 'width' => 100.0, 'angle' => 90.0]);

        $response = $this->get(route('suppliers.export', $supplier));

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');

        $data = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('supplier', $data);
        $this->assertArrayHasKey('layups', $data);
        $this->assertEquals('Test Supplier', $data['supplier']['name']);
        $this->assertCount(1, $data['layups']);
        $this->assertEquals('Test Layup', $data['layups'][0]['name']);
        $this->assertCount(2, $data['layups'][0]['layers']);
    }

    public function test_export_includes_correct_layer_data()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.5, 'width' => 100.25, 'angle' => 45.75]);

        $response = $this->get(route('suppliers.export', $supplier));

        $data = json_decode($response->getContent(), true);
        $layer = $data['layups'][0]['layers'][0];

        $this->assertEquals(1, $layer['layer_order']);
        $this->assertEquals(10.5, $layer['thickness']);
        $this->assertEquals(100.25, $layer['width']);
        $this->assertEquals(45.75, $layer['angle']);
    }

    public function test_export_empty_supplier()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.export', $supplier));

        $response->assertStatus(200);
        $data = json_decode($response->getContent(), true);

        $this->assertArrayHasKey('supplier', $data);
        $this->assertArrayHasKey('layups', $data);
        $this->assertCount(0, $data['layups']);
    }
}
