@props(['coupon', 'loopIteration' => 20])
@php
    $link = route('coupon.details', [
        'storeSlug'  => $coupon->store->slug,
        'couponSlug' => $coupon->slug,
    ]);     

    $bgClass = $loopIteration % 3 == 0
        ? 'card-success-bg'
        : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
@endphp

<div class="card-item d-flex justify-content-between align-items-center gap-5 {{ $bgClass }}" style="margin-top:10px;margin-left:0px;margin-bottom:20px; width:800px ">

    <div class="card-item__content d-flex gap-4">
        <img style="width: 80px;border-radius:8px"
             src="{{ asset('assets/images/stores') }}/{{ $coupon->store->thumbnail }}"
             alt="{{ $coupon->name }}">

        <h5 class="card-item__title d-flex flex-column justify-content-center gap-2 my-0">
            <a href="{{ $link }}" class="card-item__title-link">
                {{ __($coupon->discount_value . ' off - ' . $coupon->name) }}
            </a>

            <p style="font-size: 14px" class="my-0">
                {{ $coupon->description}}
            </p>

            <!-- ✅ Expiry Added -->
            <p style="font-size: 12px" class="my-0 text-muted">
                <strong>Expires:</strong>
                @if($coupon->expires)
                    {{ \Carbon\Carbon::parse($coupon->expires)->format('d M Y') }}
                @else
                    <span class="text-success">No Expiry</span>
                @endif
            </p>
        </h5>
    </div>

    <div>
        <a style="display: flex !important;min-width:200px"
    href="{{ $link }}"
    class="btn btn-primary justify-content-center align-items-center gap-2">

        {{ $coupon->coupon_type === 'codes' ? 'Get Code' : 'Get Deal' }}

    </a>

    </div>

</div>
