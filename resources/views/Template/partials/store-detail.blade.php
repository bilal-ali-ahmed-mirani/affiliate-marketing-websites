@if($coupons->count() > 0)
    @foreach($coupons as $coupon)
        <div class="col-xl-6 col-lg-6 col-md-6">
            <div class="campaign-card">
                <div class="campaign-card__inner">
                    <!-- Coupon Type Badge -->
                    <span class="campaign-card__badge campaign-card__badge--{{ $coupon->coupon_type }}">
                        {{ ucfirst($coupon->coupon_type) }}
                    </span>
                    
                    <!-- Title -->
                    <h3 class="campaign-card__title">
                        <a href="{{ $coupon->affiliate_link ?? '#' }}" target="_blank">
                            {{ $coupon->title }}
                        </a>
                    </h3>
                    
                    <!-- Description -->
                    <p class="campaign-card__text">
                        {{ Str::limit($coupon->description, 100) }}
                    </p>
                    
                    <!-- Categories -->
                    @if($coupon->categories->count() > 0)
                        <div class="campaign-card__tags">
                            @foreach($coupon->categories as $category)
                                <span class="campaign-card__tag">{{ $category->name }}</span>
                            @endforeach
                        </div>
                    @endif
                    
                    <!-- Coupon Code -->
                    @if($coupon->code)
                        <div class="coupon-code mt-3">
                            <strong>Code:</strong>
                            <span class="bg-light p-2 rounded">{{ $coupon->code }}</span>
                        </div>
                    @endif
                    
                    <!-- Expiry -->
                    @if($coupon->expiry_date)
                        <div class="campaign-card__time">
                            <i class="lar la-clock"></i>
                            Expires: {{ date('d M, Y', strtotime($coupon->expiry_date)) }}
                        </div>
                    @endif
                    
                    <!-- Button -->
                    <div class="campaign-card__btn">
                        <a href="{{ $coupon->affiliate_link ?? '#' }}" 
                           class="btn btn--base btn--sm" 
                           target="_blank">
                            Get Offer <i class="las la-external-link-alt"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @endforeach
    
    <!-- Pagination -->
    @if($coupons->hasPages())
        <div class="col-12">
            <div class="pagination-wrapper mt-4">
                {{ $coupons->links() }}
            </div>
        </div>
    @endif
    
@else
    <div class="col-12">
        <div class="alert alert-info text-center py-5">
            <div class="mb-3">
                <i class="las la-search fa-3x text-muted"></i>
            </div>
            <h4>No coupons found</h4>
            <p>Try changing your filters or search terms.</p>
        </div>
    </div>
@endif