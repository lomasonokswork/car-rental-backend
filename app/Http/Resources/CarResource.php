<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CarResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
{
    return [
        'id' => $this->id,
        'brand' => $this->brand,
        'model' => $this->model,
        'year' => $this->year,
        'seats' => $this->seats,
        'transmission' => $this->transmission->value,
        'transmission_label' => $this->transmission->getLabel(),
        'fuel' => $this->fuel->value,
        'fuel_label' => $this->fuel->getLabel(),
        'price_per_day' => (float) $this->price_per_day,
        'image_url' => $this->image_path ? asset('storage/' . $this->image_path) : null,
        'is_available' => $this->is_available,
        'description' => $this->description,
        'category' => new CategoryResource($this->whenLoaded('category')),
    ];
}
}
