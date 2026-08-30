<?php

namespace App\Http\Resources\Main\Salon;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Carbon;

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
            'city' => $this->city->name,
            'state' => $this->state->name,
            'slug' => $this->slug,
            'name' => $this->name,
            'image' => $this->getFirstMediaUrl('image') == "" ? asset('salon.png') :  $this->getFirstMediaUrl('image'),
            'rating' => $this->averageRating(1) ?? 0,
            'categories' => $this->categories->map(function ($category) {
                return [
                      'id' => $category->id,
                      'name' => $category->name,
                      'slug' => $category->slug,
                ];
            })
        ];
    }
}
