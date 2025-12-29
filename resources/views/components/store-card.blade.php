@props(['store', 'loopIteration' => 1])
@php
    $link = route('store.details', $store->slug ?? '');
    $bgClass = $loopIteration % 3 == 0 ? 'card-success-bg' : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
@endphp

<div class="card-item {{ $bgClass }}">
    <a href="{{ $link }}" class="card-item__thumb">
        <img src="{{ asset('assets/images/stores') }}/{{ $store->thumbnail }}" alt="{{ $store->name }}">
    </a>
    <div class="card-item__content">
        <h5 class="card-item__title text-center">
            <a href="{{ $link }}" class="card-item__title-link">
                {{ __($store->name) }}
            </a>
        </h5>
        <div class="card-item__button">
            <a style="display: flex !important" href="{{ $link }}"
                class="btn-outline--white btn w-100 justify-content-center align-items-center gap-2 ">
                <span>

                    {{ $store->coupons_count }}
                </span>
                Coupons{{-- {{ showAmount($store->payout_per_conversion) }} --}}
                <i class="fa-solid fa-arrow-right ps-2"></i>
            </a>
        </div>
    </div>
</div>
