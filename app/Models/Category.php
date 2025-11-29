<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;

class Category extends Model {
    use GlobalStatus;
     protected $fillable = ['name', 'slug', 'description', 'image', 'status'];
    public function scopeActive($query) {
        return $query->where('status', Status::ENABLE);
    }

    public function campaigns() {
        return $this->hasMany(Campaign::class, 'category_id');
    }
}
