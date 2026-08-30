<?php

namespace App\Http\Resources\Main\Salon\Archive;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class SalonResource extends JsonResource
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
            'name' => $this->name,
            'slug' => $this->slug,
            'city' => $this->city->name,
            'state' => $this->state->name,
            'image' => $this->getFirstMediaUrl('image') == "" ? asset('salon.png') :  $this->getFirstMediaUrl('image'),
            'address' => $this->address,
            'ratings' => $this->averageRating(1) ?? 0,
            'reviews_count' => $this->numberOfReviews(),
            'start_from_price' => floatval($this->services->min('price_usd')),
            'categories' => $this->categories->map(function ($category) {
                return [
                    'id' => $category->id,
                    'name' => $category->name,
                    'slug' => $category->slug,
                ];
            }),

        ];
    }
}
