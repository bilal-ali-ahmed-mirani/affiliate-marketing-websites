    @extends($activeTemplate . 'layouts.app')

    @section('app')
        @include($activeTemplate . 'partials.header')

        <main class="container" style="margin-top:150px;">
            <div class="row">
                <div class="col-lg-8">
                    <div class="my-3 mb-5">

                        @include($activeTemplate . 'partials.couponDetailsCard')
                    </div>

                    <section>
                        <h4>Most popular Best Wig Outlet coupons.</h4>

                        @forelse($coupons as $coupon)
                            @include('Template::partials.popularCouponsCarde', [
                                'coupon' => $coupon,
                                'loopIteration' => $loop->iteration,
                            ])
                        @empty
                            <p>No related coupons found.</p>
                        @endforelse
                    </section>
                </div>
                <div class="col-lg-4">
                    @include($activeTemplate . 'partials.recentPost')
                </div>
            </div>

        </main>
<div>
     @include($activeTemplate . 'partials.couponCommentFrom')
</div>
        @include($activeTemplate . 'partials.footer')
    @endsection
