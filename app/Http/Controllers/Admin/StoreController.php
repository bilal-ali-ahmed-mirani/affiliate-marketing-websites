<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use App\Rules\FileTypeValidate;
use Illuminate\Http\Request;

class StoreController extends Controller
{
    public function index(Request $request)
    {
        $pageTitle = 'Stores';
        $stores = Store::searchable(['name', 'description'])
            ->withCount('campaigns')
            ->orderBy('id', 'desc')
            ->paginate(getPaginate());
        
        return view('admin.store.index', compact('pageTitle', 'stores'));
    }

    public function store(Request $request, $id = 0)
    {
        $imageValidate = $id ? 'nullable' : 'required';
        
        $request->validate([
            'name' => 'required|max:255|unique:stores,name,' . $id,
            'slug' => 'required|max:255|unique:stores,slug,' . $id,
            'description' => 'nullable|string|max:1000',
            'home_url' => 'required|url|max:255',
            'affiliate_url' => 'required|url|max:255',
            'thumbnail' => [$imageValidate, new FileTypeValidate(['jpg', 'jpeg', 'png', 'webp'])],
            'meta_keywords' => 'nullable|array',
            'meta_description' => 'nullable|string|max:500',
            'og_image' => ['nullable', new FileTypeValidate(['jpg', 'jpeg', 'png', 'webp'])]
        ]);

        if ($id) {
            $store = Store::findOrFail($id);
            $notification = 'Store updated successfully';
        } else {
            $store = new Store();
            $notification = 'Store added successfully';
        }

        // Thumbnail upload
        if ($request->hasFile('thumbnail')) {
            try {
                $oldThumbnail = $store->thumbnail ?? null;
                $store->thumbnail = fileUploader($request->thumbnail, getFilePath('store'), getFileSize('store'), $oldThumbnail);
            } catch (\Exception $e) {
                $notify[] = ['error', 'Thumbnail could not be uploaded'];
                return back()->withNotify($notify);
            }
        }

        // OG Image upload
        if ($request->hasFile('og_image')) {
            try {
                $oldOgImage = $store->og_image ?? null;
                $store->og_image = fileUploader($request->og_image, getFilePath('store'), getFileSize('store'), $oldOgImage);
            } catch (\Exception $e) {
                $notify[] = ['error', 'OG Image could not be uploaded'];
                return back()->withNotify($notify);
            }
        }

        $store->name = $request->name;
        $store->slug = slug($request->slug);
        $store->description = $request->description;
        $store->home_url = $request->home_url;
        $store->affiliate_url = $request->affiliate_url;
        $store->featured_store = $request->featured_store ? 1 : 0;
        $store->meta_keywords = $request->meta_keywords ? implode(',', $request->meta_keywords) : null;
        $store->meta_description = $request->meta_description;
        $store->save();

        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }

    public function status($id)
    {
        return Store::changeStatus($id);
    }

    public function featured($id)
    {
        $store = Store::findOrFail($id);
        $store->featured_store = $store->featured_store ? 0 : 1;
        $store->save();

        $notification = $store->featured_store ? 'Store marked as featured' : 'Store removed from featured';
        
        $notify[] = ['success', $notification];
        return back()->withNotify($notify);
    }
}