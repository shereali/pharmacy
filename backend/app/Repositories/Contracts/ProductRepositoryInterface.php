<?php

namespace App\Repositories\Contracts;

use App\Models\Product;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductRepositoryInterface
{
    public function findById(int $id): ?Product;
    public function findBySlug(string $slug): ?Product;
    public function getAll(int $perPage = 15): LengthAwarePaginator;
    public function getFeatured(int $limit = 10): Collection;
    public function search(string $query): Collection;
    public function getByCategory(int $categoryId, int $perPage = 15): LengthAwarePaginator;
    public function getRelated(int $productId, int $limit = 10): Collection;
    public function create(array $data): Product;
    public function update(int $id, array $data): Product;
    public function delete(int $id): bool;
}
