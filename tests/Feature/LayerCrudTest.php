<?php

namespace Tests\Feature;

use App\Models\Layer;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayerCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_create_layer_form()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);

        $response = $this->get(route('layups.layers.create', $layup));

        $response->assertStatus(200);
        $response->assertViewIs('layers.create');
    }

    public function test_can_create_layer()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);

        $response = $this->post(route('layups.layers.store', $layup), [
            'layer_order' => 1,
            'thickness' => 10.5,
            'width' => 100.0,
            'angle' => 45.0,
        ]);

        $response->assertRedirect(route('layups.show', $layup));
        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
        ]);
    }

    public function test_cannot_create_duplicate_layer_order()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1]);

        $response = $this->post(route('layups.layers.store', $layup), [
            'layer_order' => 1,
            'thickness' => 10.5,
            'width' => 100.0,
            'angle' => 45.0,
        ]);

        $response->assertSessionHasErrors('layer_order');
    }

    public function test_can_view_edit_layer_form()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        $layer = Layer::factory()->create(['layup_id' => $layup->id]);

        $response = $this->get(route('layups.layers.edit', [$layup, $layer]));

        $response->assertStatus(200);
        $response->assertViewIs('layers.edit');
    }

    public function test_can_update_layer()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        $layer = Layer::factory()->create(['layup_id' => $layup->id, 'thickness' => 10.0]);

        $response = $this->put(route('layups.layers.update', [$layup, $layer]), [
            'layer_order' => $layer->layer_order,
            'thickness' => 20.5,
            'width' => 100.0,
            'angle' => 45.0,
        ]);

        $response->assertRedirect(route('layups.show', $layup));
        $this->assertDatabaseHas('clt_layers', ['id' => $layer->id, 'thickness' => 20.50]);
    }

    public function test_can_delete_layer()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        $layer = Layer::factory()->create(['layup_id' => $layup->id]);

        $response = $this->delete(route('layups.layers.destroy', [$layup, $layer]));

        $response->assertRedirect(route('layups.show', $layup));
        $this->assertDatabaseMissing('clt_layers', ['id' => $layer->id]);
    }
}
