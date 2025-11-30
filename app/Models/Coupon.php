<?php

namespace App\Models;

use App\Constants\Status;
use App\Traits\GlobalStatus;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Support\Str;

class Coupon extends Model
{
    use GlobalStatus;

    protected $fillable = [
        'name',
        'slug',
        'description',
        'store_id',
        'coupon_type',
        'coupon_code',
        'coupon_url',
        'start_date',
        'expires',
        'discount_value',
        'meta_keywords',
        'meta_description',
        'status'
    ];

    protected $casts = [
        'start_date' => 'date',
        'expires' => 'date',
        'status' => 'boolean'
    ];

    // Boot method for auto slug generation
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($coupon) {
            $coupon->slug = $coupon->generateUniqueSlug();
        });

        static::updating(function ($coupon) {
            if ($coupon->isDirty('name')) {
                $coupon->slug = $coupon->generateUniqueSlug();
            }
        });
    }

    // Generate unique slug
    public function generateUniqueSlug()
    {
        $slug = Str::slug($this->name);
        $originalSlug = $slug;
        $count = 1;

        while (static::where('slug', $slug)->where('id', '!=', $this->id ?? 0)->exists()) {
            $slug = $originalSlug . '-' . $count;
            $count++;
        }

        return $slug;
    }

    // Relationships
    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }

    public function categories(): BelongsToMany
    {
        return $this->belongsToMany(Category::class, 'category_coupon');
    }

    // Scopes
    public function scopeActive($query)
    {
        return $query->where('status', Status::ENABLE);
    }

    public function scopeSearchable($query, $columns, $like = true)
    {
        $search = request()->search;
        if ($search) {
            foreach ($columns as $column) {
                if ($like) {
                    $query->orWhere($column, 'like', "%$search%");
                } else {
                    $query->orWhere($column, $search);
                }
            }
        }
        return $query;
    }

    // Accessors
    public function getCouponTypeTextAttribute()
    {
        return match($this->coupon_type) {
            'sales' => 'Sales',
            'codes' => 'Codes',
            'printable' => 'Printable',
            default => 'Unknown'
        };
    }

    public function getIsExpiredAttribute()
    {
        if (!$this->expires) {
            return false;
        }
        return now()->gt($this->expires);
    }

    public function getIsActiveAttribute()
    {
        if ($this->is_expired) {
            return false;
        }

        if ($this->start_date && now()->lt($this->start_date)) {
            return false;
        }

        return $this->status == Status::ENABLE;
    }
}