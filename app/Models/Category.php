<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Category extends Model {
    use GlobalStatus;
     protected $fillable = ['name', 'slug', 'description', 'image', 'status'];
    public function scopeActive($query) {
        return $query->where('status', Status::ENABLE);
    }

       public function campaigns() {
        return $this->hasMany(Campaign::class, 'category_id');
    }

    public function coupons(): BelongsToMany
    {
        return $this->belongsToMany(Coupon::class, 'category_coupon');
    }
}
