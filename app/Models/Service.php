<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Service extends Model implements HasMedia
{

    use InteractsWithMedia , HasSlug;
    protected $guarded = ['id'];

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile();
    }


    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }


    public  function category()
    {
        return $this->belongsTo(Category::class)->withDefault(['name' => 'no-category']);
    }

    public function reserveDates()
    {
        return $this->hasMany(ServiceReserveDate::class);
    }


    public function reserveTimes()
    {
        return $this->hasManyThrough(ServiceReserveTime::class ,
            ServiceReserveDate::class ,
            'service_id' ,
            'service_reserve_date_id' ,
            'id' , 'id');
    }

}
