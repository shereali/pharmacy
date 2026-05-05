<?php

namespace App\Services\Contracts;

use App\DTOs\OrderDTO;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;

interface OrderServiceInterface
{
    public function createOrder(OrderDTO $dto): array;
    public function getUserOrders(Request $request): LengthAwarePaginator;
    public function getOrderById(int $id): ?array;
    public function updateOrderStatus(int $id, string $status): array;
    public function cancelOrder(int $id): bool;
    public function reorder(int $orderId): array;
    public function trackOrder(string $trackingNumber): array;
}
