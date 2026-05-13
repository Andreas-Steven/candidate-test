<?php

namespace Tests\Feature;

use App\Models\Layer;
use App\Models\Layup;
use App\Models\Supplier;
use App\Services\ConflictResolverService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ConflictResolutionTest extends TestCase
{
    use RefreshDatabase;

    public function test_can_detect_thickness_conflict()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.0]);

        $service = app(ConflictResolverService::class);
        $conflicts = $service->detectConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 20.0, 'width' => 100.0, 'angle' => 45.0],
        ]);

        $this->assertCount(1, $conflicts);
        $this->assertEquals(1, $conflicts[0]['layer_order']);
    }

    public function test_can_detect_width_conflict()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'width' => 100.0]);

        $service = app(ConflictResolverService::class);
        $conflicts = $service->detectConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 10.0, 'width' => 200.0, 'angle' => 45.0],
        ]);

        $this->assertCount(1, $conflicts);
    }

    public function test_can_detect_angle_conflict()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'angle' => 45.0]);

        $service = app(ConflictResolverService::class);
        $conflicts = $service->detectConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 90.0],
        ]);

        $this->assertCount(1, $conflicts);
    }

    public function test_no_conflict_when_values_match()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 45.0]);

        $service = app(ConflictResolverService::class);
        $conflicts = $service->detectConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 10.0, 'width' => 100.0, 'angle' => 45.0],
        ]);

        $this->assertCount(0, $conflicts);
    }

    public function test_skip_strategy_keeps_existing_data()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.0]);

        $service = app(ConflictResolverService::class);
        $service->resolveConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 20.0, 'width' => 100.0, 'angle' => 45.0],
        ], 'skip');

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 10.00,
        ]);
    }

    public function test_overwrite_strategy_updates_existing_data()
    {
        $supplier = Supplier::factory()->create();
        $layup = Layup::factory()->create(['supplier_id' => $supplier->id]);
        Layer::factory()->create(['layup_id' => $layup->id, 'layer_order' => 1, 'thickness' => 10.0]);

        $service = app(ConflictResolverService::class);
        $service->resolveConflicts($layup, [
            ['layer_order' => 1, 'thickness' => 20.0, 'width' => 100.0, 'angle' => 45.0],
        ], 'overwrite');

        $this->assertDatabaseHas('clt_layers', [
            'layup_id' => $layup->id,
            'layer_order' => 1,
            'thickness' => 20.00,
        ]);
    }
}
