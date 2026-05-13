<?php

namespace App\Repositories;

use App\Interfaces\LayupRepositoryInterface;
use App\Models\Layup;
use App\Models\Supplier;
use Illuminate\Pagination\Paginator;

class LayupRepository implements LayupRepositoryInterface
{
    public function findBySupplier(Supplier $supplier): Paginator
    {
        return $supplier->layups()->paginate(15);
    }

    public function find(int $id): ?Layup
    {
        return Layup::find($id);
    }

    public function create(array $data): Layup
    {
        return Layup::create($data);
    }

    public function update(Layup $layup, array $data): Layup
    {
        $layup->update($data);
        return $layup;
    }

    public function delete(Layup $layup): bool
    {
        return $layup->delete();
    }
}
