<?php

use App\Http\Controllers\SiteController;
use Illuminate\Support\Facades\Route;

Route::get('/clear', function () {
    \Illuminate\Support\Facades\Artisan::call('optimize:clear');
});
// Route::get('/add', function () {
//     return 'helllo';
// });
    // Route::get('/add','addCoupon');
// Route::get('/add', 'SiteController@addCoupon');  

Route::get('cron', 'CronController@cron')->name('cron');

// Campaign Conversion Tracking
Route::prefix('track')->name('track.')->group(function () {
    Route::get('connect/{uuid}', 'TrackController@connect')->name('connect');
    Route::get('store/{uuid}', 'TrackController@store')->name('store');
});

// User Support Ticket
Route::controller('TicketController')->prefix('ticket')->name('ticket.')->group(function () {
    Route::get('/', 'supportTicket')->name('index');
    Route::get('new', 'openSupportTicket')->name('open');
    Route::post('create', 'storeSupportTicket')->name('store');
    Route::get('view/{ticket}', 'viewTicket')->name('view');
    Route::post('reply/{id}', 'replyTicket')->name('reply');
    Route::post('close/{id}', 'closeTicket')->name('close');
    Route::get('download/{attachment_id}', 'ticketDownload')->name('download');
});

// Stores Routes
Route::controller('SiteController')->group(function () {
    Route::get('stores', 'stores')->name('stores');
    Route::get('/add', 'add');
    Route::get('store/{slug}', 'storeDetails')->name('store.details');  

    Route::get('store-filter/{slug}/{type}', 'storeDetailsFilter')->name('store.filter.details');

    Route::get('coupons',    'coupons')->name('coupons');
     Route::get('store/{storeSlug}/{couponSlug}', 'couponDetails')->name('coupon.details');
    Route::get('coupons/filter', 'couponsFilter')->name('coupons.filter');
    Route::get('coupons/category/{slug}', 'couponsByCategory')->name('coupons.category');
    Route::get('coupons/store/{slug}', 'couponsByStore')->name('coupons.store');    
     Route::get('store/{slug}/filter', 'storeDetailsFilterAjax')->name('store.details.filter');
 

    Route::get('campaigns/{category_id?}', 'campaigns')->name('campaigns');
    Route::get('campaign/filter', 'campaignsFilter')->name('campaigns.filter');
    Route::get('campaign/details/{slug}', 'campaignDetails')->name('campaign.details');

    Route::get('/contact', 'contact')->name('contact');
    Route::post('/contact', 'contactSubmit');
    Route::get('/change/{lang?}', 'changeLanguage')->name('lang');

    Route::post('/subscribe', 'subscribe')->name('subscribe');

    Route::get('cookie-policy', 'cookiePolicy')->name('cookie.policy');

    Route::get('/cookie/accept', 'cookieAccept')->name('cookie.accept');

    Route::get('blogs', 'blogs')->name('blogs');
    Route::get('blog/{slug}', 'blogDetails')->name('blog.details');

    Route::get('policy/{slug}', 'policyPages')->name('policy.pages');

    Route::get('placeholder-image/{size}', 'placeholderImage')->withoutMiddleware('maintenance')->name('placeholder.image');
    Route::get('maintenance-mode', 'maintenance')->withoutMiddleware('maintenance')->name('maintenance');

    Route::get('/{slug}', 'pages')->name('pages');
    Route::get('/', 'index')->name('home');

});
