<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class CouponController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Coupons';
        $emptyMessage = 'No coupons found';
        
        $coupons = Coupon::searchable(['name', 'description', 'discount_value', 'coupon_code'])
            ->with(['store', 'categories'])
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());

        // Modal ke liye stores aur categories pass karo
        $stores = Store::active()->get();
        $categories = Category::active()->get();
        
        return view('admin.coupon.index', compact('pageTitle', 'coupons', 'emptyMessage', 'stores', 'categories'));
    }

    public function store(Request $request, $id = 0)
    {
        $request->validate([
            'name' => 'required|max:255|unique:coupons,name,' . $id,
            'description' => 'nullable|string|max:1000',
            'store_id' => 'required|exists:stores,id',
            'category_ids' => 'required|array',
            'category_ids.*' => 'exists:categories,id',
            'coupon_type' => 'required|in:sales,codes,printable',
            'coupon_code' => 'required_if:coupon_type,codes|nullable|max:100',
            'coupon_url' => 'required|url|max:255',
            'start_date' => 'nullable|date',
            'expires' => 'nullable|date|after_or_equal:start_date',
            'discount_value' => 'required|max:255',
            'meta_keywords' => 'nullable|array',
            'meta_description' => 'nullable|string|max:500',
        ]);

        if ($id) {
            $coupon = Coupon::findOrFail($id);
            $notification = 'Coupon updated successfully';
        } else {
            $coupon = new Coupon();
            $notification = 'Coupon added successfully';
        }

        $coupon->name = $request->name;
        $coupon->description = $request->description;
        $coupon->store_id = $request->store_id;
        $coupon->coupon_type = $request->coupon_type;
        $coupon->coupon_code = $request->coupon_code;
        $coupon->coupon_url = $request->coupon_url;
        $coupon->start_date = $request->start_date;
        $coupon->expires = $request->expires;
        $coupon->discount_value = $request->discount_value;
        $coupon->meta_keywords = $request->meta_keywords ? implode(',', $request->meta_keywords) : null;
        $coupon->meta_description = $request->meta_description;
        
        $coupon->save();

        // Sync categories (many-to-many)
        $coupon->categories()->sync($request->category_ids);

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Coupon::changeStatus($id);
    }
}