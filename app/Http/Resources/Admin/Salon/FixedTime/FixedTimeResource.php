<?php

namespace App\Http\Resources\Admin\Salon\FixedTime;

use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class FixedTimeResource extends JsonResource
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
            'salon_id' => $this->salon_id,
            'salon' => $this->salon->name,
            'time' => Carbon::parse($this->time)->format('H:i'),
            'status' => $this->status == 1 ? "active" : "inactive"
        ];
    }
}
