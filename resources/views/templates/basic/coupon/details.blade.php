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
                        <h3>Realted Coupon</h3>
                        @include($activeTemplate . 'partials.popularCouponsCarde')
                    </section>
                </div>
                <div class="col-lg-4">
                    @include($activeTemplate . 'partials.recentPost')
                </div>
            </div>

        </main>

        @include($activeTemplate . 'partials.footer')
    @endsection
