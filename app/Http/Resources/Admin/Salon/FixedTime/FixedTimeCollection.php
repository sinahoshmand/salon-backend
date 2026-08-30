<?php

namespace App\Http\Resources\Admin\Salon\FixedTime;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\ResourceCollection;

class FixedTimeCollection extends ResourceCollection
{
    /**
     * Transform the resource collection into an array.
     *
     * @return array<int|string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'data' => $this->collection,
            'status' => 'success',
            'code' => 200
        ];
    }
}
