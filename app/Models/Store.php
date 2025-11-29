<?php

namespace App\Models;

use App\Traits\GlobalStatus;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    use GlobalStatus;

    protected $fillable = [
        'name',
        'slug', 
        'description',
        'home_url',
        'affiliate_url',
        'thumbnail',
        'featured_store',
        'meta_keywords',
        'meta_description',
        'og_image'
    ];

    public function campaigns()
    {
        return $this->hasMany(Campaign::class);
    }

    // Featured store ke liye scope
    public function scopeFeatured($query)
    {
        return $query->where('featured_store', 1);
    }

    // Slug unique check
    public function scopeSlug($query, $slug)
    {
        return $query->where('slug', $slug);
    }
}