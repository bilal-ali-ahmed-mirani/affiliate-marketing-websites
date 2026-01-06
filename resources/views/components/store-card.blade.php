@props(['store', 'loopIteration' => 1])
@php
    $link = route('store.details', $store->slug ?? '');
    $bgClass = $loopIteration % 3 == 0 ? 'card-success-bg' : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
@endphp

<div class="card-item {{ $bgClass }}">
    <div class="d-flex justify-content-center align-items-center">

        <a style="width: 200px" href="{{ $link }}" class="rounded-4 overflow-hidden d-block">
            <img  src="{{ asset('assets/images/stores') }}/{{ $store->thumbnail }}" alt="{{ $store->name }}">
        </a>
    </div>
    <div class="card-item__content">
        <h5 class="card-item__title text-center mt-4">
            <a href="{{ $link }}" class="card-item__title-link text-primary">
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
