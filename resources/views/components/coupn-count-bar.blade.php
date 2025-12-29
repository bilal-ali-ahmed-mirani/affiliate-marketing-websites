@props(['couponCount', 'store'])
@php
    $activeType = request()->route('type') ?? 'all';
@endphp
{{-- @php
    $link = route('coupon.details', [
        'storeSlug'  => $coupon->store->slug,
        'couponSlug' => $coupon->slug,
    ]);

    $bgClass = $loopIteration % 3 == 0
        ? 'card-success-bg'
        : ($loopIteration % 2 == 0 ? 'card-base-two-bg' : '');
@endphp --}}

<!-- ✅ Styles (INLINE) -->
<style>
    .filter-btn {
        border: 2px solid #0d6efd;
        background-color: transparent;
        color: #0d6efd;
        padding: 6px 18px;
        border-radius: 20px;
        font-size: 13px;
        cursor: pointer;
        transition: all 0.2s ease-in-out;
    }

    .filter-btn:hover {
        background-color: #0d6efd;
        color: #fff;
    }

    .filter-btn.active {
        background-color: #0d6efd;
        color: #fff;
        border-color: #0d6efd;
    }
</style>

<!-- ✅ Static Buttons -->
<div class="d-flex gap-2 mb-4 flex-wrap coupon-filter-buttons">

    <a href="{{ route('store.filter.details', ['slug' => $store->slug, 'type' => 'all']) }}">
        <button type="button"
            class="filter-btn {{ $activeType === 'all' ? 'active' : '' }}">
            All {{ $store->coupons_count }}
        </button>
    </a>

    <a href="{{ route('store.filter.details', ['slug' => $store->slug, 'type' => 'codes']) }}">
        <button type="button"
            class="filter-btn {{ $activeType === 'codes' ? 'active' : '' }}">
            Code {{ $couponCount['codes'] }}
        </button>
    </a>

    <a href="{{ route('store.filter.details', ['slug' => $store->slug, 'type' => 'sales']) }}">
        <button type="button"
            class="filter-btn {{ $activeType === 'sales' ? 'active' : '' }}">
            Sales {{ $couponCount['sales'] }}
        </button>
    </a>

    <a href="{{ route('store.filter.details', ['slug' => $store->slug, 'type' => 'printable']) }}">
        <button type="button"
            class="filter-btn {{ $activeType === 'printable' ? 'active' : '' }}">
            Printable {{ $couponCount['printable'] }}
        </button>
    </a>

</div>
