    @props(['coupon', 'loopIteration' => 1])
    @php
        $link =
            route('coupon.details', [
                'storeSlug' => $coupon->store->slug,
                'couponSlug' => $coupon->slug,
            ]) .
            '?type=' .
            $coupon->coupon_type;

        $bgClass = $loopIteration % 3 == 0 ? 'card-success-bg' : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
    @endphp

    <div class="card-item d-flex flex-column   justify-content-between align-items-center gap-3 {{ $bgClass }}">

        <div class="bg-white rounded-circle d-flex align-items-center justify-content-center" style="width: 180px; height: 180px; ">
            <img style="width: 100px; "
                src="{{ asset('assets/images/stores') }}/{{ $coupon->store->thumbnail }}" alt="{{ $coupon->name }}">

        </div>

        <div class="d-flex flex-column gap-4">

            <div class="card-item__content  ">
    
                <h5 class="card-item__title d-flex flex-column justify-content-center gap-2 my-0">
                    <p style="font-size: 16px;font-weight:600" class="my-0">
                        {{ $coupon->store->name }}
                    </p>
                    <a href="{{ $link }}" class="card-item__title-link text-primary">
                        {{ __($coupon->discount_value . ' off - ' . $coupon->name) }}
                    </a>
    
                    <p style="font-size: 14px" class="my-0">
                        {{ $coupon->description }}
                    </p>
    
                    <!-- ✅ Expiry Added -->
                    <p style="font-size: 12px" class="my-0 text-muted">
                        <strong>Expires:</strong>
                        @if ($coupon->expires)
                            {{ \Carbon\Carbon::parse($coupon->expires)->format('d M Y') }}
                        @else
                            <span class="text-success">No Expiry</span>
                        @endif
                    </p>
                </h5>
            </div>
    
            <div>
                <a style="display: flex !important;min-width:200px" href="{{ $link }}"
                    class="btn btn-primary justify-content-center align-items-center gap-2">
    
                    {{ $coupon->coupon_type === 'codes' ? 'Get Code' : 'Get Deal' }}
    
                </a>
            </div>
        </div>

    </div>
