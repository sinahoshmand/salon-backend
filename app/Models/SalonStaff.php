<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;

class SalonStaff extends Model implements HasMedia
{
     use InteractsWithMedia;
     protected $guarded = ['id'];
     protected $casts = ['social_media' => 'array'];

     public function salon()
     {
         return $this->belongsTo(Salon::class);
     }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile();
    }
}
