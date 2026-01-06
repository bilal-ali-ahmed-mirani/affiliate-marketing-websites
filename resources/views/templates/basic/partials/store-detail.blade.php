@forelse($coupons as $coupon)
    <div class="store-detail-card">
        <x-coupon-card :coupon="$coupon" :loop-iteration="$loop->iteration" />
    </div>
@empty
    <div class="text-center mt-4">
        <p class="text-muted">No Coupons Found</p>
    </div>
@endforelse

@if ($coupons->hasPages())
    <nav aria-label="Page navigation example" class="mt-5">
        {{ paginateLinks($coupons) }}
    </nav>
@endif
