<?php

namespace App\Services\Contracts;

use Illuminate\Database\Eloquent\Collection;

interface CategoryServiceInterface
{
    public function getAllCategories(): Collection;
    public function getCategoryById(int $id): ?array;
    public function getCategoryBySlug(string $slug): ?array;
    public function getCategoryWithProducts(string $slug, int $productLimit = 20): ?array;
    public function getRootCategories(): Collection;
    public function getSubCategories(int $parentId): Collection;
}
