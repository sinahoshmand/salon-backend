<?php

namespace App\Http\Resources\Main\Service;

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
        $locale = $request->lang;
      
        return  [
            'id' => $this->id,
            'slug' => $this->slug,
            'name' => $this->getTranslation('name' , $locale ?? 'en'),
            'image' => $this->getFirstMediaUrl('image'),
            'icon' => $this->getFirstMediaUrl('icon'),
            'related_services' => $this->services_count
        ];
    }
}
