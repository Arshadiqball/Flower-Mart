<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CityPages extends Model
{
    use HasFactory;

    protected $fillable = [
        'title', 'slug','breadcrumb', 'page_description', 'meta_title', 'meta_description', 'meta_keyword','sort_order'
    ];

    public function cities()
    {
        return $this->belongsToMany(City::class, 'city_page_city', 'city_page_id', 'city_id');
    }

    public function hasAllCities()
    {
        return $this->cities()->where('name', 'All')->exists();
    }
}
