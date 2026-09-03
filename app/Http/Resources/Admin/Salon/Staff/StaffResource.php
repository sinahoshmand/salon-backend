<?php

namespace App\Http\Resources\Admin\Salon\Staff;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class StaffResource extends JsonResource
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
           'image' => $this->getFirstMediaUrl('image') ,
           'name' => $this->name,
           'job' => $this->job_title,
           'social_media' => $this->social_media,
           'status' => $this->status == 1 ? "active" : "inactive"
        ];
    }
}
