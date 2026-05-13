<?php

namespace App\Interfaces;

use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Pagination\Paginator;

interface LayupRepositoryInterface
{
    public function findBySupplier(Supplier $supplier): Paginator;
    public function find(int $id): ?Layup;
    public function create(array $data): Layup;
    public function update(Layup $layup, array $data): Layup;
    public function delete(Layup $layup): bool;
}
