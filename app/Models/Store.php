<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Store extends Model
{
    protected $guarded = ['id'];

    // Status constants
    const ENABLE  = 1;
    const DISABLE = 0;

    // Cast attributes
    protected $casts = [
        'featured_store' => 'boolean',
        'status' => 'boolean',
    ];



    // Accessors
    public function getStatusBadgeAttribute()
    {
        if ($this->status == self::ENABLE) {
            return '<span class="badge badge--success">'.trans('Enabled').'</span>';
        } else {
            return '<span class="badge badge--danger">'.trans('Disabled').'</span>';
        }
    }

    // Scope for search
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

    // Status change method
    public static function changeStatus($id)
    {
        $store = self::find($id);
        if ($store) {
            $store->status = $store->status == self::ENABLE ? self::DISABLE : self::ENABLE;
            $store->save();
            
            $notify[] = ['success', 'Status changed successfully'];
            return back()->withNotify($notify);
        }
        
        $notify[] = ['error', 'Store not found'];
        return back()->withNotify($notify);
    }
}