<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use App\Models\Page;
use App\Models\Store;
use App\Models\Coupon;
use App\Models\Campaign;
use App\Models\Category;
use App\Models\Frontend;
use App\Models\Language;
use App\Constants\Status;
use App\Models\Subscriber;
use App\Models\TrafficType;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Models\SupportTicket;
use App\Models\SupportMessage;
use App\Models\AdminNotification;
use Illuminate\Support\Facades\DB;
use App\Models\CampaignTrafficType;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\Validator;

class SiteController extends Controller
{
    public function index()
    {
        $pageTitle   = 'Home';
        $sections    = Page::where('tempname', activeTemplate())->where('slug', '/')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;

        // Featured stores for homepage
        $featuredStores = Store::active()
            ->where('featured_store', true)
            ->withCount(['coupons' => function ($query) {
                $query->active();
            }])
            ->orderByDesc('id')
            ->take(8)
            ->get();
        // return $featuredStores;
        return view('Template::home', compact('pageTitle', 'sections', 'seoContents', 'seoImage', 'featuredStores'));
    }

    // Add these new methods for stores
    public function stores()
    {
        $pageTitle   = 'All Stores';
        $stores      = Store::active()
            ->withCount(['coupons' => function ($query) {
                $query->active();
            }])
            ->orderBy('name')
            ->paginate(16);
        // dd($stores);
        // $categories 

        // return [
        //     'pageTitle' => $pageTitle,
        //     'stores' => $stores->items(),
        //     'pagination' => [
        //         'current_page' => $stores->currentPage(),
        //         'last_page' => $stores->lastPage(),
        //         'per_page' => $stores->perPage(),
        //         'total' => $stores->total(),
        //     ]
        // ];


        //     $pageTitle = 'Stores';
        // $campaigns = Campaign::running()->searchable(['title', 'description'])->whereHas('category', function ($query) {
        //     $query->active();
        // });

        // if ($categoryId) {
        //     $campaigns = $campaigns->where('category_id', $categoryId);
        // }

        // $campaigns  = $campaigns->latest()->paginate(12);
        // $categories = Category::active()->withCount(['campaigns' => function ($query) {
        //     $query->running();
        // }])->get();
        // $traffics = TrafficType::active()->get();
        return view('Template::stores.index', compact('pageTitle', 'stores'));
        // return view('Template::campaign.index', compact('pageTitle', 'stores', 'categories', 'traffics', 'categoryId'));
    }

    public function storeDetails($slug)
    {
        $store = Store::active()->where('slug', $slug)->firstOrFail();

        $coupons = $store->coupons()
            ->active()
            ->with(['categories', 'store'])
            ->latest()
            ->paginate(4);

        $pageTitle = $store->name;
        $titleImage =  asset('assets/images/stores') . '/' . $store->thumbnail;

         
        // dd($coupons);                                                                  
        $couponCount = [
            'all' => $store->coupons()->active()->count(),
            'printable' => $store->coupons()->active()->where('coupon_type', 'printable')->count(),
            'sales' => $store->coupons()->active()->where('coupon_type', 'sales')->count(),
            'codes' => $store->coupons()->active()->where('coupon_type', 'codes')->count(),
        ];


        return view('Template::stores.details', compact('couponCount', 'pageTitle', 'store', 'coupons', 'titleImage'));

        // return [
        //     'store' => $store,
        //     'coupons' => $coupons->items(),
        //     'pageTitle' => $pageTitle,
        //     'pagination' => [
        //         'current_page' => $coupons->currentPage(),
        //         'last_page' => $coupons->lastPage(),
        //         'per_page' => $coupons->perPage(),
        //         'total' => $coupons->total(),
        //     ]
        // ];

        // $campaign = Campaign::running()->where('slug', $slug)->withWhereHas('category', function ($query) {
        //     $query->active();
        // })->with(['advertiser'])->firstOrFail();
        // $pageTitle = 'Campaign Detail';
    }
public function storeDetailsFilter(Request $request, $slug, $type = null)
{
    $store = Store::active()->where('slug', $slug)->firstOrFail();
    
    // Base query
    $query = $store->coupons()
        ->active()
        ->with(['categories', 'store']);

    // Coupon type filter
    if ($type && $type != 'all') {
        $query->where('coupon_type', $type);
    }

    // Search filter
    if ($request->search) {
        $query->where(function ($q) use ($request) {
            $q->where('title', 'LIKE', '%' . $request->search . '%')
                ->orWhere('description', 'LIKE', '%' . $request->search . '%');
        });
    }

    // Category filter
    if ($request->category && !in_array('all', $request->category)) {
        $query->whereHas('categories', function ($q) use ($request) {
            $q->whereIn('categories.id', $request->category);
        });
    }

    // Sorting
    // if ($request->sort) {
    //     switch ($request->sort) {
    //         case 'Most Recent':
    //             $query->latest();
    //             break;
    //         case 'Highest Budget':
    //             $query->orderBy('budget', 'desc');
    //             break;
    //         case 'Lowest Budget':
    //             $query->orderBy('budget', 'asc');
    //             break;
    //         case 'Most conversions':
    //             $query->orderBy('conversions', 'desc');
    //             break;
    //     }
    // }

    // Simple pagination
    $coupons = $query->paginate(4);

    // ✅ SIRF NORMAL REQUEST HANDLE KARO
    // AJAX wala part COMPLETELY HATA DO
    
    $pageTitle = $store->name;
    $titleImage = asset('assets/images/stores') . '/' . $store->thumbnail;

    $couponCount = [
        'all' => $store->coupons()->active()->count(),
        'printable' => $store->coupons()->active()->where('coupon_type', 'printable')->count(),
        'sales' => $store->coupons()->active()->where('coupon_type', 'sales')->count(),
        'codes' => $store->coupons()->active()->where('coupon_type', 'codes')->count(),
    ];

    $activeTemplate = activeTemplate();
    return view($activeTemplate . '.stores.details', compact(
        'activeTemplate',
        'couponCount',
        'pageTitle',
        'store',
        'coupons',
        'titleImage'
    ));
}

    public function coupons()
    {

         
      
        $pageTitle = 'All Coupons';
        $coupons = Coupon::active()
            ->with(['store', 'categories'])
            ->whereHas('store', function ($query) {
                $query->active();
            })
            ->latest()
            ->paginate(12);

 
          return view('Template::coupon.index', compact('pageTitle', 'coupons'));



    }
    // public function add()
    // {
    //     $coupons = DB::table('coupons')
    //         ->get();

    //     foreach ($coupons as $coupon) {
    //         $randomCode = strtoupper(
    //             'SAVE' . rand(100, 999) . chr(rand(65, 90))
    //         );

    //         DB::table('coupons')
    //             ->where('id', $coupon->id)
    //             ->update([
    //                 'coupon_code' => $randomCode,

    //             ]);
    //     }

    //     echo "<h2>Coupon codes generated successfully!</h2>";
    // }
    // {
    //     $data = [];

    //     $couponTypes = ['sales', 'codes', 'printable'];

    //     for ($i = 1; $i <= 1000; $i++) {
    //         $data[] = [
    //             'name' => 'Coupon ' . $i,
    //             'slug' => 'coupon-' . $i . '-' . rand(1000, 9999),
    //             'description' => 'Flat discount coupon ' . $i,
    //             'store_id' => rand(1, 3), // sirf 1,2,3
    //             'coupon_type' => $couponTypes[array_rand($couponTypes)],
    //             'coupon_url' => 'https://example.com/coupon-' . $i,
    //             'start_date' => now(),
    //             'expires' => now()->addDays(rand(5, 30)),
    //             'discount_value' => rand(10, 70) . '%',
    //             'meta_keywords' => 'discount, sale, offer',
    //             'meta_description' => 'Best discount coupon ' . $i,
    //             'status' => rand(0, 1),
    //             'created_at' => now(),
    //             'updated_at' => now(),
    //         ];
    //     }

    //     DB::table('coupons')->insert($data);

    //     echo "<h1>100 Random Coupons Added Successfully</h1>";
    // }


    public function upDate()
    {
        $coupon = DB::table('coupons')
            ->where('discount_value', '600$')
            ->update([
                'name' => 'updated'

            ]);
    }


    public function couponDetails(Request $request, $storeSlug, $couponSlug)
    {
        $store = Store::active()
            ->where('slug', $storeSlug)
            ->firstOrFail();

        $pageTitle = $store->name;

        // Current coupon
        $coupon = Coupon::active()
            ->where('slug', $couponSlug)
            ->where('store_id', $store->id)
            ->with(['store', 'categories'])
            ->firstOrFail();

        // 🔥 URL se type lo
        $type = $request->query('type', $coupon->coupon_type);

        // ❌ agar URL type coupon ke type se match na kare
        if ($type !== $coupon->coupon_type) {
            abort(404);
        }

        // ✅ SAME TYPE ke related coupons
        $coupons = Coupon::active()
            ->where('store_id', $store->id)
            ->where('coupon_type', $type)   // ⭐ MAIN LINE
            ->where('id', '!=', $coupon->id)
            ->with(['store', 'categories'])
            ->latest()
            ->take(4)
            ->get();

        $user        = auth()->user();

        return view('Template::coupon.details', compact(
            'store',
            'pageTitle',
            'coupon',
            'coupons',
            'type',
            'user'
        ));
    }


    public function couponsFilter(Request $request)
    {
        $coupons = Coupon::active()
            ->with(['store', 'categories'])
            ->whereHas('store', function ($query) {
                $query->active();
            });

        if ($request->store && !in_array('on', $request->store)) {
            $coupons = $coupons->whereIn('store_id', $request->store);
        }

        if ($request->category && !in_array('on', $request->category)) {
            $coupons = $coupons->whereHas('categories', function ($query) use ($request) {
                $query->whereIn('categories.id', $request->category);
            });
        }

        if ($request->coupon_type && !in_array('on', $request->coupon_type)) {
            $coupons = $coupons->whereIn('coupon_type', $request->coupon_type);
        }

        if ($request->sort) {
            switch ($request->sort) {
                case 'newest':
                    $coupons = $coupons->orderBy('created_at', 'desc');
                    break;
                case 'oldest':
                    $coupons = $coupons->orderBy('created_at', 'asc');
                    break;
                case 'expiring':
                    $coupons = $coupons->orderBy('expires', 'asc');
                    break;
            }
        } else {
            $coupons = $coupons->latest();
        }

        $coupons = $coupons->paginate(12);

        return view("Template::partials.coupons", compact('coupons'));
    }

    public function couponsByCategory($slug)
    {
        $category = Category::active()->where('slug', $slug)->firstOrFail();

        $pageTitle = "Coupons - " . $category->name;
        $coupons = Coupon::active()
            ->with(['store', 'categories'])
            ->whereHas('store', function ($query) {
                $query->active();
            })
            ->whereHas('categories', function ($query) use ($category) {
                $query->where('categories.id', $category->id);
            })
            ->latest()
            ->paginate(12);

        return view('Template::coupons_category', compact('pageTitle', 'coupons', 'category'));
    }

    public function couponsByStore($slug)
    {
        $store = Store::active()->where('slug', $slug)->firstOrFail();
        //  $category = Category::active()->where('slug', $slug)->firstOrFail();
        $pageTitle = "Coupons - " . $store->name;
        $coupons = $store->coupons()
            ->active()
            ->with('categories')
            ->latest()
            ->paginate(12);

        return view('Template::coupons_store', compact('pageTitle', 'coupons', 'store'));
    }




    // Existing methods remain same...
    public function pages($slug)
    {
        $page        = Page::where('tempname', activeTemplate())->where('slug', $slug)->firstOrFail();
        $pageTitle   = $page->name;
        $sections    = $page->secs;
        $seoContents = $page->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::pages', compact('pageTitle', 'sections', 'seoContents', 'seoImage'));
    }

    public function contact()
    {
        $pageTitle   = "Contact Us";
        $user        = auth()->user();
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::contact', compact('pageTitle', 'user', 'sections', 'seoContents', 'seoImage'));
    }
    public function couponCommentFrom()
    {
        $pageTitle   = "Contact Us";
        $user        = [auth()->user()];
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'contact')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::coupon.details', compact('pageTitle', 'user', 'sections', 'seoContents', 'seoImage'));
    }

    public function contactSubmit(Request $request)
    {
        $request->validate([
            'name'    => 'required',
            'email'   => 'required|email',
            'subject' => 'required|string|max:255',
            'message' => 'required',
        ]);

        $request->session()->regenerateToken();

        if (!verifyCaptcha()) {
            $notify[] = ['error', 'Invalid captcha provided'];
            return back()->withNotify($notify);
        }

        $random = getNumber();

        $ticket             = new SupportTicket();
        $ticket->user_id    = auth()->id() ?? 0;
        $ticket->name       = $request->name;
        $ticket->email      = $request->email;
        $ticket->priority   = Status::PRIORITY_MEDIUM;
        $ticket->ticket     = $random;
        $ticket->subject    = $request->subject;
        $ticket->last_reply = Carbon::now();
        $ticket->status     = Status::TICKET_OPEN;
        $ticket->save();

        $adminNotification            = new AdminNotification();
        $adminNotification->user_id   = auth()->id() ?? 0;
        $adminNotification->title     = 'A new contact message has been submitted';
        $adminNotification->click_url = urlPath('admin.ticket.view', $ticket->id);
        $adminNotification->save();

        $message                    = new SupportMessage();
        $message->support_ticket_id = $ticket->id;
        $message->message           = $request->message;
        $message->save();

        $notify[] = ['success', 'Ticket created successfully!'];

        return to_route('ticket.view', [$ticket->ticket])->withNotify($notify);
    }

    public function policyPages($slug)
    {
        $policy      = Frontend::where('slug', $slug)->where('data_keys', 'policy_pages.element')->firstOrFail();
        $pageTitle   = $policy->data_values->title;
        $seoContents = $policy->seo_content;
        $seoImage    = $seoContents?->image ? frontendImage('policy_pages', $seoContents?->image, getFileSize('seo'), true) : null;
        return view('Template::policy', compact('policy', 'pageTitle', 'seoContents', 'seoImage'));
    }

    public function changeLanguage($lang = null)
    {
        $language = Language::where('code', $lang)->first();
        if (!$language) {
            $lang = 'en';
        }

        session()->put('lang', $lang);
        return back();
    }

    public function blogs()
    {
        $pageTitle   = 'Blog';
        $blogs       = Frontend::where('data_keys', 'blog.element')->orderByDesc('id')->paginate(getPaginate());
        $sections    = Page::where('tempname', activeTemplate())->where('slug', 'blog')->first();
        $seoContents = $sections->seo_content;
        $seoImage    = $seoContents?->image ? getImage(getFilePath('seo') . '/' . $seoContents?->image, getFileSize('seo')) : null;
        return view('Template::blogs', compact('pageTitle', 'blogs', 'sections', 'seoContents', 'seoImage'));
    }

    public function blogDetails($slug)
    {
        $blog        = Frontend::where('slug', $slug)->where('data_keys', 'blog.element')->firstOrFail();
        $recentBlogs = Frontend::where('data_keys', 'blog.element')->where('id', '!=', $blog->id)->orderBy('id', 'desc')->take(5)->get();
        $pageTitle   = 'Blog Details';
        $seoContents = $blog->seo_content;
        $seoImage    = $seoContents?->image ? frontendImage('blog', $seoContents?->image, getFileSize('seo'), true) : null;
        return view('Template::blog_details', compact('blog', 'pageTitle', 'seoContents', 'seoImage', 'recentBlogs'));
    }

    public function cookieAccept()
    {
        Cookie::queue('gdpr_cookie', gs('site_name'), 43200);
    }

    public function cookiePolicy()
    {
        $cookieContent = Frontend::where('data_keys', 'cookie.data')->first();
        abort_if($cookieContent->data_values->status != Status::ENABLE, 404);
        $pageTitle = 'Cookie Policy';
        $cookie    = Frontend::where('data_keys', 'cookie.data')->first();
        return view('Template::cookie', compact('pageTitle', 'cookie'));
    }

    public function placeholderImage($size = null)
    {
        $imgWidth  = explode('x', $size)[0];
        $imgHeight = explode('x', $size)[1];
        $text      = $imgWidth . '×' . $imgHeight;
        $fontFile  = realpath('assets/font/solaimanLipi_bold.ttf');
        $fontSize  = round(($imgWidth - 50) / 8);
        if ($fontSize <= 9) {
            $fontSize = 9;
        }
        if ($imgHeight < 100 && $fontSize > 30) {
            $fontSize = 30;
        }

        $image     = imagecreatetruecolor($imgWidth, $imgHeight);
        $colorFill = imagecolorallocate($image, 100, 100, 100);
        $bgFill    = imagecolorallocate($image, 255, 255, 255);
        imagefill($image, 0, 0, $bgFill);
        $textBox    = imagettfbbox($fontSize, 0, $fontFile, $text);
        $textWidth  = abs($textBox[4] - $textBox[0]);
        $textHeight = abs($textBox[5] - $textBox[1]);
        $textX      = ($imgWidth - $textWidth) / 2;
        $textY      = ($imgHeight + $textHeight) / 2;
        header('Content-Type: image/jpeg');
        imagettftext($image, $fontSize, 0, $textX, $textY, $colorFill, $fontFile, $text);
        imagejpeg($image);
        imagedestroy($image);
    }

    public function maintenance()
    {
        $pageTitle = 'Maintenance Mode';
        if (gs('maintenance_mode') == Status::DISABLE) {
            return to_route('home');
        }
        $maintenance = Frontend::where('data_keys', 'maintenance.data')->first();
        return view('Template::maintenance', compact('pageTitle', 'maintenance'));
    }

    public function subscribe(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email|unique:subscribers,email',
        ]);

        if ($validator->fails()) {
            return responseError('validation_failed', $validator->errors());
        }

        $subscriber        = new Subscriber();
        $subscriber->email = $request->email;
        $subscriber->save();

        return responseSuccess('subscribed', ['Thanks for subscribing!']);
    }

    public function campaigns($categoryId = 0)
    {
        $pageTitle = 'Stores';
        $campaigns = Campaign::running()->searchable(['title', 'description'])->whereHas('category', function ($query) {
            $query->active();
        });

        if ($categoryId) {
            $campaigns = $campaigns->where('category_id', $categoryId);
        }

        $campaigns  = $campaigns->latest()->paginate(12);
        $categories = Category::active()->withCount(['campaigns' => function ($query) {
            $query->running();
        }])->get();
        $traffics = TrafficType::active()->get();
        return view('Template::campaign.index', compact('pageTitle', 'campaigns', 'categories', 'traffics', 'categoryId'));
    }

    public function campaignsFilter(Request $request)
    {
        $campaigns = Campaign::running()->searchable(['title', 'description'])->whereHas('category', function ($query) {
            $query->active();
        });
        if ($request->category && !in_array('on', $request->category)) {
            $campaigns = $campaigns->whereIn('category_id', $request->category);
        }

        if ($request->traffic_type && !in_array('on', $request->traffic_type)) {
            $traffics  = CampaignTrafficType::whereIn('traffic_type_id', $request->traffic_type)->pluck('campaign_id')->toArray();
            $campaigns = $campaigns->whereIn('id', $traffics);
        }

        if ($request->date) {
            switch ($request->date) {
                case 'Today':
                    $campaigns = $campaigns->whereDate('starts_at', today());
                    break;

                case 'Yesterday':
                    $campaigns = $campaigns->whereDate('starts_at', Carbon::yesterday());
                    break;

                case 'Last 7 Days':
                    $campaigns = $campaigns->whereBetween('starts_at', [now()->subDays(7), now()]);
                    break;

                case 'Last 30 Days':
                    $campaigns = $campaigns->whereBetween('starts_at', [now()->subDays(30), now()]);
                    break;
            }
        }

        if ($request->sort) {
            switch ($request->sort) {
                case 'Most Recent':
                    $campaigns = $campaigns->orderBy('created_at', 'desc');
                    break;

                case 'Highest Budget':
                    $campaigns = $campaigns->orderBy('budget', 'desc');
                    break;

                case 'Lowest Budget':
                    $campaigns = $campaigns->orderBy('budget', 'asc');
                    break;

                case 'Most Conversions':
                    $campaigns = $campaigns->orderBy('conversion_limit', 'desc');
                    break;
            }
        }

        if ($request->date == 'on' && $request->sort == 'on' && ($request->traffic_type && in_array('on', $request->traffic_type)) && ($request->category && in_array('on', $request->category))) {
            $campaigns = $campaigns->latest();
        }

        $campaigns = $campaigns->paginate(12);

        return view("Template::partials.campaigns", compact('campaigns'));
    }

    public function campaignDetails($slug,)
    {
        $campaign = Campaign::running()->where('slug', $slug)->withWhereHas('category', function ($query) {
            $query->active();
        })->with(['advertiser'])->firstOrFail();
        $pageTitle = 'Campaign Detail';
        return view('Template::campaign.details', compact('pageTitle', 'campaign'));
    }
}
