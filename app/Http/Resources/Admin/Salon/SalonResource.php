<?php

namespace App\Http\Resources\Admin\Salon;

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
            'service_count' => $this->services_count ,
            'owner' => $this->owner->name,
            'slug' => $this->slug,
            'country_id' => $this->city->country_id,
            'city_id' => $this->city_id,
            'state_id' => $this->state_id,
            'city' => $this->city->name,
            'state' => $this->state->name,
            'owner_id' => $this->salon_owner_id ,
            'name' => $this->name,
            'small_desc' => $this->small_desc,
            'description' => $this->description,
            'video' => $this->video,
            'faqs' => $this->faqs,
            'coordinates'=> $this->coordinates,
            'image' => $this->getFirstMediaUrl('image') == "" ? asset('salon.png') :  $this->getFirstMediaUrl('image'),
            'address' => $this->address,
            'phone' => $this->phone,
            'rating' => $this->averageRating(1) ?? 0,
            'social_media' => $this->social_media,
            'benefits' => $this->benefits,
            'opening_hours' => $this->opening_hours,
            'date'=> Carbon::create($this->created_at)->format('d-m-Y'),
            'status' => $this->status == 1 ? "active" : "inactive"
        ];
    }
}
