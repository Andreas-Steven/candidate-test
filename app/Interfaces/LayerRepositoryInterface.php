<?php

namespace App\Interfaces;

use App\Models\Layer;
use App\Models\Layup;
use Illuminate\Pagination\Paginator;

interface LayerRepositoryInterface
{
    public function findByLayup(Layup $layup): Paginator;
    public function find(int $id): ?Layer;
    public function create(array $data): Layer;
    public function update(Layer $layer, array $data): Layer;
    public function delete(Layer $layer): bool;
}
