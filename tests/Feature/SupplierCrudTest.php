<?php

namespace Tests\Feature;

use App\Models\Supplier;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SupplierCrudTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_view_suppliers_index()
    {
        Supplier::factory()->count(3)->create();

        $response = $this->get(route('suppliers.index'));

        $response->assertStatus(200);
        $response->assertViewIs('suppliers.index');
    }

    public function test_can_search_suppliers()
    {
        Supplier::factory()->create(['name' => 'Test Supplier']);
        Supplier::factory()->create(['name' => 'Another Supplier']);

        $response = $this->get(route('suppliers.index', ['search' => 'Test']));

        $response->assertStatus(200);
    }

    public function test_can_view_create_supplier_form()
    {
        $response = $this->get(route('suppliers.create'));

        $response->assertStatus(200);
        $response->assertViewIs('suppliers.create');
    }

    public function test_can_create_supplier()
    {
        $response = $this->post(route('suppliers.store'), [
            'name' => 'New Supplier',
        ]);

        $response->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseHas('suppliers', ['name' => 'New Supplier']);
    }

    public function test_cannot_create_duplicate_supplier()
    {
        Supplier::factory()->create(['name' => 'Test Supplier']);

        $response = $this->post(route('suppliers.store'), [
            'name' => 'Test Supplier',
        ]);

        $response->assertSessionHasErrors('name');
    }

    public function test_can_view_supplier_detail()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.show', $supplier));

        $response->assertStatus(200);
        $response->assertViewIs('suppliers.show');
    }

    public function test_can_view_edit_supplier_form()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.edit', $supplier));

        $response->assertStatus(200);
        $response->assertViewIs('suppliers.edit');
    }

    public function test_can_update_supplier()
    {
        $supplier = Supplier::factory()->create(['name' => 'Old Name']);

        $response = $this->put(route('suppliers.update', $supplier), [
            'name' => 'New Name',
        ]);

        $response->assertRedirect(route('suppliers.show', $supplier));
        $this->assertDatabaseHas('suppliers', ['id' => $supplier->id, 'name' => 'New Name']);
    }

    public function test_can_delete_supplier()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->delete(route('suppliers.destroy', $supplier));

        $response->assertRedirect(route('suppliers.index'));
        $this->assertDatabaseMissing('suppliers', ['id' => $supplier->id]);
    }

    public function test_can_export_supplier()
    {
        $supplier = Supplier::factory()->create();

        $response = $this->get(route('suppliers.export', $supplier));

        $response->assertStatus(200);
        $response->assertHeader('Content-Disposition');
    }
}
