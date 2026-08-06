<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ProductResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'category_id' => $this->category_id,
            'category' => new CategoryResource($this->whenLoaded('category')),
            'name' => $this->name,
            'slug' => $this->slug,
            'short_description' => $this->short_description,
            'description' => $this->description,
            'benefits' => $this->benefits,
            'directions' => $this->directions,
            'ingredients' => $this->ingredients,
            'price' => (float) $this->price,
            'size' => $this->size,
            'stock' => $this->stock,
            'in_stock' => $this->stock > 0,
            'image' => $this->image ? asset('storage/' . $this->image) : null,
            'images' => $this->whenLoaded('images', fn () => $this->images->map(fn ($img) => [
                'id' => $img->id,
                'path' => asset('storage/' . $img->path),
                'sort_order' => $img->sort_order,
            ])),
            'is_featured' => $this->is_featured,
            'is_active' => $this->is_active,
            'meta_title' => $this->meta_title,
            'meta_description' => $this->meta_description,
            'created_at' => $this->created_at?->toISOString(),
        ];
    }
}
