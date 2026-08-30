<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Translatable\HasTranslations;

class Menu extends Model
{
    use HasTranslations;
     public array $translatable = ['name'];
     protected $guarded = ['id'];
    public function parent()
    {
        return $this->belongsTo(Menu::class, 'parent_id');
    }

    public  function children()
    {
        return $this->hasMany(Menu::class, 'parent_id');
    }
}
