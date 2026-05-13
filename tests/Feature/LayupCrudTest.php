<?php

namespace Tests\Feature;

use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LayupCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_create_layup_form()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.layups.create', $supplier));

        $response->assertStatus(200);
        $response->assertViewIs('layups.create');
    }

    public function test_can_create_layup()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->post(route('suppliers.layups.store', $supplier), [
            'name' => 'Test Layup',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseHas('clt_layups', [
            'supplier_id' => $supplier->id,
            'name' => 'Test Layup',
        ]);
    }

    public function test_cannot_create_duplicate_layup_for_supplier()
    {
        $supplier = Supplier::factory()->create();
        Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Test Layup']);

        $response = $this->post(route('suppliers.layups.store', $supplier), [
            'name' => 'Test Layup',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_can_view_edit_layup_form()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);

        $response = $this->get(route('suppliers.layups.edit', [$supplier, $layup]));

        $response->assertStatus(200);
        $response->assertViewIs('layups.edit');
    }

    public function test_can_update_layup()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id, 'name' => 'Old Name']);

        $response = $this->put(route('suppliers.layups.update', [$supplier, $layup]), [
            'name' => 'New Name',
        ]);

        $response->assertRedirect(route('layups.show', $layup));
        $this->assertDatabaseHas('clt_layups', ['id' => $layup->id, 'name' => 'New Name']);
    }

    public function test_can_delete_layup()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);

        $response = $this->delete(route('suppliers.layups.destroy', [$supplier, $layup]));

        $response->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseMissing('clt_layups', ['id' => $layup->id]);
    }
}
