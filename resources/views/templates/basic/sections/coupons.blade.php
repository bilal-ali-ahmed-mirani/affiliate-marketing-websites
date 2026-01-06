@php
    $campaignSection = getContent('campaigns.content', true);
    // $stores = \App\Models\Store::active()
    //     ->withCount([
    //         'coupons' => function ($query) {
    //             $query->active();
    //         },
    //     ])
    //     ->latest()
    //     ->take(8)
    //     ->get();


        $coupons = \App\Models\Coupon::active()
            ->with(['store', 'categories'])
            ->whereHas('store', function ($query) {
                $query->active();
            })
            ->latest()
            ->take(8)
        ->get();

@endphp

<div class="campaign-section my-60">
    <div class="container">
        <div class="section-heading">
            <div class="left-thumb-wrapper">
                <div class="left-thumb"></div>
                <div class="border-shape"></div>
            </div>
            <div class="right-thumb-wrapper">
                <div class="right-thumb"></div>
                <div class="border-shape"></div>
            </div>
            <span class="section-heading__subtitle">
                Coupons
            </span>

            <h3 class="section-heading__title">
               Trending Coupons, Discounts <br> Promotions

            </h3>

             
        </div>

        

        <div class="row gy-4 justify-content-center">
            @forelse ($coupons as $coupon)
                <div class="col-xl-3 col-lg-4 col-sm-6">
                       <x-coupon-card-vertical :coupon="$coupon" :loop-iteration="$loop->iteration" />
                    {{-- <x-campaign-card :campaign="$store" :loop-iteration="$loop->iteration" /> --}}
                </div>  
            @empty
                <div class="col-xl-3 col-lg-4 col-sm-6">
                    <div class="text-center">
                        <i class="las la-2x la-clipboard-list"></i>
                        <br>
                        @lang('No coupons found yet!')
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
