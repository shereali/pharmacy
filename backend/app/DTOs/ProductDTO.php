<?php

namespace App\DTOs;

use Illuminate\Http\Request;

class ProductDTO
{
    public function __construct(
        public readonly string $name,
        public readonly string $slug,
        public readonly string $description,
        public readonly float $price,
        public readonly ?float $sale_price = null,
        public readonly int $category_id,
        public readonly string $manufacturer,
        public readonly string $generic_name,
        public readonly string $form,
        public readonly ?string $dosage = null,
        public readonly ?string $side_effects = null,
        public readonly int $stock = 0,
        public readonly bool $is_featured = false,
        public readonly bool $requires_prescription = false,
        public readonly ?string $image = null,
        public readonly ?array $images = null,
    ) {}

    public static function fromRequest(Request $request): self
    {
        return new self(
            name: $request->input('name'),
            slug: $request->input('slug'),
            description: $request->input('description'),
            price: (float) $request->input('price'),
            sale_price: $request->has('sale_price') ? (float) $request->input('sale_price') : null,
            category_id: (int) $request->input('category_id'),
            manufacturer: $request->input('manufacturer'),
            generic_name: $request->input('generic_name'),
            form: $request->input('form'),
            dosage: $request->input('dosage'),
            side_effects: $request->input('side_effects'),
            stock: (int) $request->input('stock', 0),
            is_featured: $request->boolean('is_featured', false),
            requires_prescription: $request->boolean('requires_prescription', false),
            image: $request->input('image'),
            images: $request->has('images') ? $request->input('images') : null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'slug' => $this->slug,
            'description' => $this->description,
            'price' => $this->price,
            'sale_price' => $this->sale_price,
            'category_id' => $this->category_id,
            'manufacturer' => $this->manufacturer,
            'generic_name' => $this->generic_name,
            'form' => $this->form,
            'dosage' => $this->dosage,
            'side_effects' => $this->side_effects,
            'stock' => $this->stock,
            'is_featured' => $this->is_featured,
            'requires_prescription' => $this->requires_prescription,
            'image' => $this->image,
            'images' => $this->images,
        ];
    }
}
