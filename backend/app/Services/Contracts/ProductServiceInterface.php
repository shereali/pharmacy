<?php

namespace App\Services\Contracts;

use App\DTOs\ProductDTO;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface ProductServiceInterface
{
    public function getAllProducts(Request $request): LengthAwarePaginator;
    public function getProductById(int $id): ?array;
    public function getProductBySlug(string $slug): ?array;
    public function createProduct(ProductDTO $dto): array;
    public function updateProduct(int $id, ProductDTO $dto): array;
    public function deleteProduct(int $id): bool;
    public function searchProducts(string $query): array;
    public function getRelatedProducts(int $productId, int $limit = 10): array;
}
