<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class OrderDTO
{
    public function __construct(
        public readonly int $user_id,
        public readonly array $items,
        public readonly string $shipping_address,
        public readonly string $shipping_phone,
        public readonly ?string $shipping_name = null,
        public readonly ?string $notes = null,
        public readonly string $payment_method = 'cod',
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            user_id: $request->user()->id,
            items: $request->input('items'),
            shipping_address: $request->input('shipping_address'),
            shipping_phone: $request->input('shipping_phone'),
            shipping_name: $request->input('shipping_name'),
            notes: $request->input('notes'),
            payment_method: $request->input('payment_method', 'cod'),
        );
    }

    public function toArray(): array
    {
        return [
            'user_id' => $this->user_id,
            'items' => $this->items,
            'shipping_address' => $this->shipping_address,
            'shipping_phone' => $this->shipping_phone,
            'shipping_name' => $this->shipping_name,
            'notes' => $this->notes,
            'payment_method' => $this->payment_method,
        ];
    }
}
