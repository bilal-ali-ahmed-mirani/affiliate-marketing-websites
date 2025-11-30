@extends('admin.layouts.app')

@section('panel')
    <div class="row">
        <div class="col-lg-12">
            <div class="card b-radius--10">
                <div class="card-body p-0">
                    <div class="table-responsive--md table-responsive">
                        <table class="table table--light style--two">
                            <thead>
                                <tr>
                                    <th>@lang('Name')</th>
                                    <th>@lang('Store')</th>
                                    <th>@lang('Categories')</th>
                                    <th>@lang('Type')</th>
                                    <th>@lang('Code')</th>
                                    <th>@lang('Discount')</th>
                                    <th>@lang('Expires')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($coupons as $coupon)
                                    <tr>
                                        <td>
                                            <span class="fw-bold">{{ __($coupon->name) }}</span>
                                            @if($coupon->description)
                                                <br>
                                                <small class="text-muted">{{ Str::limit($coupon->description, 50) }}</small>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="badge badge--primary">{{ $coupon->store->name }}</span>
                                        </td>
                                        <td>
                                            @foreach($coupon->categories as $category)
                                                <span class="badge badge--dark">{{ $category->name }}</span>
                                            @endforeach
                                        </td>
                                        <td>
                                            <span class="badge badge--info">{{ $coupon->coupon_type_text }}</span>
                                        </td>
                                        <td>
                                            @if($coupon->coupon_type == 'codes' && $coupon->coupon_code)
                                                <span class="badge badge--success">{{ $coupon->coupon_code }}</span>
                                            @else
                                                <span class="text-muted">-</span>
                                            @endif
                                        </td>
                                        <td>
                                            <span class="fw-bold text--success">{{ $coupon->discount_value }}</span>
                                        </td>
                                        <td>
                                            @if($coupon->expires)
                                                @if($coupon->is_expired)
                                                    <span class="badge badge--danger">@lang('Expired')</span>
                                                @else
                                                    <span class="text--small">{{ $coupon->expires->format('M d, Y') }}</span>
                                                @endif
                                            @else
                                                <span class="badge badge--success">@lang('No Expiry')</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php echo $coupon->statusBadge; @endphp
                                        </td>
                                        <td>
                                            <div class="button--group">
                                                <button type="button" class="btn btn-outline--primary btn-sm editButton" 
                                                    data-coupon="{{ $coupon }}"
                                                    data-categories="{{ $coupon->categories->pluck('id') }}">
                                                    <i class="las la-pen"></i> @lang('Edit')
                                                </button>

                                                @if ($coupon->status == Status::DISABLE)
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                            data-question="@lang('Are you sure to enable this coupon?')"
                                                            data-action="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                            data-question="@lang('Are you sure to disable this coupon?')"
                                                            data-action="{{ route('admin.coupon.status', $coupon->id) }}">
                                                        <i class="la la-eye-slash"></i> @lang('Disable')
                                                    </button>
                                                @endif
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td class="text-muted text-center" colspan="100%">{{ __($emptyMessage) }}</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
                @if ($coupons->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($coupons) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Coupon Modal --}}
    <div class="modal fade" id="couponModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('Add New Coupon')</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span><i class="las la-times"></i></span>
                    </button>
                </div>
                <form method="POST">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Coupon Name')</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Store')</label>
                                    <select class="form-control" name="store_id" required>
                                        <option value="">@lang('Select Store')</option>
                                        @foreach($stores as $store)
                                            <option value="{{ $store->id }}">{{ $store->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                        </div>

                        <div class="form-group">
                            <label>@lang('Description')</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Categories')</label>
                                    <select name="category_ids[]" class="form-control" multiple="multiple" required style="width: 100%;">
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Coupon Type')</label>
                                    <select class="form-control" name="coupon_type" id="couponType" required>
                                        <option value="">@lang('Select Type')</option>
                                        <option value="sales">@lang('Sales')</option>
                                        <option value="codes">@lang('Codes')</option>
                                        <option value="printable">@lang('Printable')</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        {{-- Coupon Code Field (Conditional) --}}
                        <div class="form-group" id="couponCodeField" style="display: none;">
                            <label>@lang('Coupon Code')</label>
                            <input type="text" class="form-control" name="coupon_code" placeholder="e.g., SAVE20, SUMMER15">
                            <small class="text--warning">@lang('Required when coupon type is "Codes"')</small>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Coupon URL')</label>
                                    <input type="url" class="form-control" name="coupon_url" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Discount Value')</label>
                                    <input type="text" class="form-control" name="discount_value" placeholder="e.g., 20% OFF, $10 OFF" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Start Date')</label>
                                    <input type="date" class="form-control" name="start_date">
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Expiry Date')</label>
                                    <input type="date" class="form-control" name="expires">
                                </div>
                            </div>
                        </div>

                        {{-- SEO Section --}}
                        <div class="card border--primary mt-3">
                            <div class="card-header bg--primary">
                                <h5 class="text-white">@lang('SEO Settings')</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label>@lang('Meta Keywords')</label>
                                    <select name="meta_keywords[]" class="form-control" multiple="multiple" style="width: 100%;">
                                        <!-- Keywords will be added dynamically -->
                                    </select>
                                    <small class="text--warning">@lang('Press enter to add a keyword')</small>
                                </div>
                                <div class="form-group">
                                    <label>@lang('Meta Description')</label>
                                    <textarea class="form-control" name="meta_description" rows="3"></textarea>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="submit" class="btn btn--primary w-100 h-45">
                            <i class="fa fa-send"></i> @lang('Submit')
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <x-confirmation-modal />
@endsection

@push('breadcrumb-plugins')
    <x-search-form />
    <button class="btn btn--lg btn-outline--primary createButton" type="button">
        <i class="las la-plus"></i> @lang('Add New Coupon')
    </button>
@endpush

@push('style')
<!-- Select2 CSS -->
<link href="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/css/select2.min.css" rel="stylesheet" />
<style>
.select2-container--default .select2-selection--multiple {
    border: 1px solid #e0e6ed;
    border-radius: 5px;
    min-height: 45px;
}
.select2-container--default .select2-selection--multiple .select2-selection__choice {
    background-color: #007bff;
    border-color: #007bff;
    color: white;
}
</style>
@endpush

@push('script')
<!-- Select2 JS -->
<script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-rc.0/dist/js/select2.min.js"></script>
<script>
    (function($) {
        "use strict"

        let modal = $('#couponModal');
        
        // Coupon type change handler function
        function toggleCouponCodeField() {
            const couponType = $('#couponType').val();
            const couponCodeField = $('#couponCodeField');
            const couponCodeInput = $('input[name="coupon_code"]');
            
            console.log('Coupon Type Changed:', couponType); // Debugging
            
            if (couponType === 'codes') {
                couponCodeField.show(300);
                couponCodeInput.prop('required', true);
                console.log('Coupon Code Field Shown'); // Debugging
            } else {
                couponCodeField.hide(300);
                couponCodeInput.prop('required', false);
                console.log('Coupon Code Field Hidden'); // Debugging
            }
        }
        
        // Initialize Select2 when page loads
        $(document).ready(function() {
            $('select[name="category_ids[]"]').select2({
                placeholder: "Select categories...",
                allowClear: true,
                width: '100%',
                dropdownParent: modal
            });

            $('select[name="meta_keywords[]"]').select2({
                tags: true,
                tokenSeparators: [','],
                placeholder: "Add keywords...",
                width: '100%',
                dropdownParent: modal
            });

            // Coupon type change handler
            $('#couponType').on('change', function() {
                toggleCouponCodeField();
            });
        });
        
        $('.createButton').on('click', function() {
            modal.find('.modal-title').text(`@lang('Add New Coupon')`);
            modal.find('form').attr('action', `{{ route('admin.coupon.store', '') }}`);
            
            // Clear all fields
            modal.find('form')[0].reset();
            modal.find('[name="category_ids[]"]').val(null).trigger('change');
            modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
            
            // Hide coupon code field initially
            $('#couponCodeField').hide();
            $('input[name="coupon_code"]').prop('required', false);
            
            modal.modal('show');
        });

        $('.editButton').on('click', function() {
            var coupon = $(this).data('coupon');
            var categoryIds = $(this).data('categories');

            modal.find('.modal-title').text(`@lang('Update Coupon')`);
            modal.find('form').attr('action', `{{ route('admin.coupon.store', '') }}/${coupon.id}`);
            
            // Fill form fields
            modal.find('[name="name"]').val(coupon.name);
            modal.find('[name="description"]').val(coupon.description);
            modal.find('[name="store_id"]').val(coupon.store_id);
            modal.find('[name="coupon_type"]').val(coupon.coupon_type);
            modal.find('[name="coupon_code"]').val(coupon.coupon_code || '');
            modal.find('[name="coupon_url"]').val(coupon.coupon_url);
            modal.find('[name="discount_value"]').val(coupon.discount_value);
            modal.find('[name="start_date"]').val(coupon.start_date ? coupon.start_date.substring(0, 10) : '');
            modal.find('[name="expires"]').val(coupon.expires ? coupon.expires.substring(0, 10) : '');
            modal.find('[name="meta_description"]').val(coupon.meta_description);

            // Set values with proper timing
            setTimeout(function() {
                // Set categories
                if (categoryIds && categoryIds.length > 0) {
                    modal.find('[name="category_ids[]"]').val(categoryIds).trigger('change');
                }
                
                // Set meta keywords
                if(coupon.meta_keywords && coupon.meta_keywords !== 'null') {
                    var keywords = coupon.meta_keywords.split(',').map(function(keyword) {
                        return keyword.trim();
                    }).filter(function(keyword) {
                        return keyword !== '' && keyword !== 'null';
                    });
                    
                    if (keywords.length > 0) {
                        modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
                        
                        keywords.forEach(function(keyword) {
                            var newOption = new Option(keyword, keyword, true, true);
                            modal.find('[name="meta_keywords[]"]').append(newOption);
                        });
                        
                        modal.find('[name="meta_keywords[]"]').trigger('change');
                    }
                }

                // Toggle coupon code field based on type - FIXED
                setTimeout(function() {
                    toggleCouponCodeField();
                }, 100);
                
            }, 300);

            modal.modal('show');
        });

        modal.on('hidden.bs.modal', function() {
            modal.find('form')[0].reset();
            modal.find('[name="category_ids[]"]').val(null).trigger('change');
            modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
            $('#couponCodeField').hide();
            $('input[name="coupon_code"]').prop('required', false);
        });

        // Also trigger on modal show for existing values
        modal.on('shown.bs.modal', function() {
            toggleCouponCodeField();
        });

    })(jQuery);
</script>
@endpush