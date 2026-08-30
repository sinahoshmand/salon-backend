<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\MediaLibrary\HasMedia;
use Spatie\MediaLibrary\InteractsWithMedia;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Translatable\HasTranslations;


class Category extends Model implements HasMedia
{
    use HasTranslations , InteractsWithMedia , HasSlug;

    protected $guarded = ['id'];
    public array $translatable = ['name'];

    public function getSlugOptions() : SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('slug_input')
            ->saveSlugsTo('slug');
    }

    public function registerMediaCollections(): void
    {
        $this->addMediaCollection('image')
            ->singleFile();
        $this->addMediaCollection('icon')
            ->singleFile();

    }


    public function services()
    {
        return $this->hasMany(Service::class , 'category_id');
    }
}
