<?php

namespace App\Http\Resources\Admin\Salon\Service;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ServiceResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        $locale = $request->locale ?? "en";
        return [
            'id' => $this->id,
            'name' => $this->name,
            'category_id' => $this->category_id,
            'category' => $this->category->name,
            'price' => $locale == "fa" ? floatval($this->price) : floatval($this->price_usd),
            'image' => $this->getFirstMediaUrl('image'),
            'slug' => $this->slug,
            'duration' => $this->duration,
            'status' => $this->status == 1 ? "active" : "inactive"

        ];
    }
}
