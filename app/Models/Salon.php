<?php

namespace App\Models;

use Digikraaft\ReviewRating\Traits\HasReviewRating;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Salon extends Model implements HasMedia
{

    use HasSlug , InteractsWithMedia , HasReviewRating;
    protected $guarded = ['id'];
    protected $casts = ['faqs' => 'array' , 'coordinates' => 'array' ,
        'social_media' => 'array' , 'benefits' => 'array' , 'opening_hours' => 'array'];

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile();
        $this->addMediaCollection('video')
            ->singleFile();
        $this->addMediaCollection('galleries');
    }

    public function owner()
    {
        return $this->belongsTo(SalonOwner::class , 'salon_owner_id')
            ->withDefault(['name' => 'No-owner']);
    }

    public function services()
    {
        return $this->hasMany(Service::class);
    }

    public function staffs()
    {
        return $this->hasMany(SalonStaff::class , 'salon_id');
    }

    public function city()
    {
        return $this->belongsTo(City::class);
    }


    public function state()
    {
        return $this->belongsTo(State::class);
    }



    public function categories()
    {
        return $this->hasManyThrough(
            Category::class,
            Service::class,
            'salon_id',
            'id',
            'id',
            'category_id'
        )->distinct();
    }

    public function reserveDates()
    {
        return $this->hasManyThrough(
            ServiceReserveDate::class,
            Service::class,
            'salon_id',
            'service_id',
            'id',
            'id'
        );
    }

}
