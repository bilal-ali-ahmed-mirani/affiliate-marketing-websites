@props(['coupon', 'loopIteration' => 1])
@php
    $link = route('coupon.details', [
        'storeSlug' => $coupon->store->slug,
        'couponSlug' => $coupon->slug,  
    ]);

    $bgClass = $loopIteration % 3 == 0 ? 'card-success-bg' : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
@endphp
<style>
    .sb-content p { 
        font-size: 14px;
    }
</style>

<div style="width:800px"
     class="card-item d-flex align-items-center gap-5 {{ $bgClass }}">

    <div class="card-item__content d-flex gap-5">

        <img style="width:200px;border-radius:50%"
             src="{{ asset('assets/images/stores') }}/{{ $coupon->store->thumbnail }}"
             alt="{{ $coupon->name }}">

        <h5 class="card-item__title d-flex flex-column justify-content-center gap-4 my-0">

            {{ $coupon->discount_value }} off - {{ $coupon->name }}

            <a style="display:flex;min-width:200px"
               href="{{ $link }}"
               class="btn btn-primary justify-content-center align-items-center gap-2">
                Go To Store
            </a>

            <div class="d-flex gap-2 flex-column sb-content">

                <p>{{ $coupon->description }}</p>

                <p>
                    <strong>Expires:</strong>
                    @if ($coupon->expires)
                        {{ \Carbon\Carbon::parse($coupon->expires)->format('d M Y') }}
                    @else
                        <span class="text-success">No Expiry</span>
                    @endif
                </p>

                <p>
                    Submitted:
                    {{ \Carbon\Carbon::parse($coupon->created_at)->diffForHumans() }}
                </p>

            </div>
        </h5>
    </div>
</div>
