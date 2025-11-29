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
                                    <th>@lang('Store')</th>
                                    <th>@lang('Home URL')</th>
                                    {{-- <th>@lang('Campaigns')</th> --}}
                                    <th>@lang('Featured')</th>
                                    <th>@lang('Status')</th>
                                    <th>@lang('Action')</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($stores as $store)
                                    <tr>
                                        <td>
                                            <div class="user">
                                                <div class="thumb">
                                                    <img src="{{ getImage(getFilePath('store') . '/' . $store->thumbnail, getFileSize('store')) }}" alt="@lang('image')" style="width: 40px; height: 40px; object-fit: cover; border-radius: 5px;">
                                                </div>
                                                <span class="name">{{ $store->name }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ $store->home_url }}" target="_blank" title="{{ $store->home_url }}">
                                                <span class="text--small">{{ \Illuminate\Support\Str::limit($store->home_url, 30) }}</span>
                                            </a>
                                        </td>
                                      
                                        <td>
                                            @if($store->featured_store)
                                                <span class="badge badge--success">@lang('Yes')</span>
                                            @else
                                                <span class="badge badge--dark">@lang('No')</span>
                                            @endif
                                        </td>
                                        <td>
                                            {!! $store->statusBadge !!}
                                        </td>
                                        <td>
                                            <div class="button--group">
                                                <button type="button" class="btn btn-outline--primary btn-sm editButton" 
                                                    data-id="{{ $store->id }}"
                                                    data-name="{{ $store->name }}"
                                                    data-slug="{{ $store->slug }}"
                                                    data-description="{{ $store->description }}"
                                                    data-home_url="{{ $store->home_url }}"
                                                    data-affiliate_url="{{ $store->affiliate_url }}"
                                                    data-featured_store="{{ $store->featured_store }}"
                                                    data-meta_keywords="{{ $store->meta_keywords }}"
                                                    data-meta_description="{{ $store->meta_description }}"
                                                    data-thumbnail="{{ getImage(getFilePath('store') . '/' . $store->thumbnail, getFileSize('store')) }}">
                                                    <i class="las la-pen"></i> @lang('Edit')
                                                </button>

                                                <button class="btn btn-sm btn-outline--info confirmationBtn"
                                                    data-question="@lang('Are you sure to toggle featured status?')"
                                                    data-action="{{ route('admin.store.featured', $store->id) }}">
                                                    <i class="las la-star"></i> 
                                                    {{ $store->featured_store ? __('Unfeature') : __('Feature') }}
                                                </button>

                                                @if ($store->status == 0)
                                                    <button class="btn btn-sm btn-outline--success confirmationBtn"
                                                            data-question="@lang('Are you sure to enable this store?')"
                                                            data-action="{{ route('admin.store.status', $store->id) }}">
                                                        <i class="la la-eye"></i> @lang('Enable')
                                                    </button>
                                                @else
                                                    <button class="btn btn-sm btn-outline--danger confirmationBtn"
                                                            data-question="@lang('Are you sure to disable this store?')"
                                                            data-action="{{ route('admin.store.status', $store->id) }}">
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
                @if ($stores->hasPages())
                    <div class="card-footer py-4">
                        {{ paginateLinks($stores) }}
                    </div>
                @endif
            </div>
        </div>
    </div>

    {{-- Store Modal --}}
    <div class="modal fade" id="storeModal">
        <div class="modal-dialog modal-lg">
            <div class="modal-content">
                <div class="modal-header">
                    <h4 class="modal-title">@lang('Add New Store')</h4>
                    <button type="button" class="close" data-bs-dismiss="modal">
                        <span><i class="las la-times"></i></span>
                    </button>
                </div>
                <form method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body">
                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Store Name')</label>
                                    <input type="text" class="form-control" name="name" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Slug')</label>
                                    <input type="text" class="form-control" name="slug" required>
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
                                    <label>@lang('Home URL')</label>
                                    <input type="url" class="form-control" name="home_url" required>
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Affiliate URL')</label>
                                    <input type="url" class="form-control" name="affiliate_url" required>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Thumbnail')</label>
                                    <x-image-uploader class="w-100" type="store" name="thumbnail" image="" :required=false />
                                </div>
                            </div>
                            <div class="col-lg-6">
                                <div class="form-group">
                                    <label>@lang('Featured Store')</label>
                                    <input type="checkbox" data-width="100%" data-onstyle="-success" data-offstyle="-danger" data-bs-toggle="toggle" data-height="40" data-on="Yes" data-off="No" name="featured_store">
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
                                    <select name="meta_keywords[]" class="form-control select2-auto-tokenize" multiple>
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
        <i class="las la-plus"></i> @lang('Add New Store')
    </button>
@endpush

@push('style')
<style>
.select2-container--default .select2-selection--multiple {
    border: 1px solid #e0e6ed;
    border-radius: 5px;
}
</style>
@endpush
@push('script')
@push('script')
<script>
    (function($) {
        "use strict"

        let modal = $('#storeModal');
        
        $('.createButton').on('click', function() {
            modal.find('.modal-title').text(`@lang('Add New Store')`);
            modal.find('form').attr('action', `{{ route('admin.store.store', '') }}`);
            modal.find('[name="featured_store"]').bootstrapToggle('off');
            
            // Clear all fields
            modal.find('input[name="name"]').val('');
            modal.find('input[name="slug"]').val('');
            modal.find('textarea[name="description"]').val('');
            modal.find('input[name="home_url"]').val('');
            modal.find('input[name="affiliate_url"]').val('');
            modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
            modal.find('textarea[name="meta_description"]').val('');
            
            modal.modal('show');
        });

        $('.editButton').on('click', function() {
            // Get all data attributes
            var storeId = $(this).data('id');
            var storeName = $(this).data('name');
            var storeSlug = $(this).data('slug');
            var storeDescription = $(this).data('description');
            var storeHomeUrl = $(this).data('home_url');
            var storeAffiliateUrl = $(this).data('affiliate_url');
            var storeFeatured = $(this).data('featured_store');
            var storeMetaKeywords = $(this).data('meta_keywords');
            var storeMetaDescription = $(this).data('meta_description');
            var storeThumbnail = $(this).data('thumbnail');

            console.log('Raw Meta Keywords:', storeMetaKeywords); // Debug line

            // Set modal title and form action
            modal.find('.modal-title').text(`@lang('Update Store')`);
            modal.find('form').attr('action', `{{ route('admin.store.store', '') }}/${storeId}`);
            
            // Fill form fields
            modal.find('input[name="name"]').val(storeName);
            modal.find('input[name="slug"]').val(storeSlug);
            modal.find('textarea[name="description"]').val(storeDescription);
            modal.find('input[name="home_url"]').val(storeHomeUrl);
            modal.find('input[name="affiliate_url"]').val(storeAffiliateUrl);
            
            // Set featured status
            if(storeFeatured == 1) {
                modal.find('[name="featured_store"]').bootstrapToggle('on');
            } else {
                modal.find('[name="featured_store"]').bootstrapToggle('off');
            }

            // Set thumbnail preview
            if(storeThumbnail) {
                modal.find('.image-upload-preview').css('background-image', `url(${storeThumbnail})`);
            }
            
            // Set meta keywords - COMPLETELY FIXED
            if(storeMetaKeywords && storeMetaKeywords !== 'null' && storeMetaKeywords.trim() !== '') {
                // First clear any existing values
                modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
                
                // Handle backslashes and split properly
                var cleanedKeywords = storeMetaKeywords.replace(/\\\\/g, '\\');
                var keywords = cleanedKeywords.split(',')
                    .map(function(keyword) {
                        return keyword.trim();
                    })
                    .filter(function(keyword) {
                        return keyword !== '' && keyword !== 'null' && keyword !== '\\';
                    });
                
                console.log('Cleaned Keywords:', keywords); // Debug line
                
                if(keywords.length > 0) {
                    // Create new options and trigger change
                    var $select = modal.find('[name="meta_keywords[]"]');
                    keywords.forEach(function(keyword) {
                        var option = new Option(keyword, keyword, true, true);
                        $select.append(option);
                    });
                    $select.trigger('change');
                }
            } else {
                modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
            }
            
            // Set meta description
            modal.find('textarea[name="meta_description"]').val(storeMetaDescription || '');

            modal.modal('show');
        });

        var defaultImage = `{{ getImage(getFilePath('store'), getFileSize('store')) }}`;
        modal.on('hidden.bs.modal', function() {
            modal.find('.image-upload-preview').css('background-image', `url(${defaultImage})`);
            modal.find('form')[0].reset();
            modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
            modal.find('[name="featured_store"]').bootstrapToggle('off');
        });

        // Initialize select2 for keywords
        $('.select2-auto-tokenize').select2({
            tags: true,
            tokenSeparators: [','],
            placeholder: "Add keywords...",
        });

    })(jQuery);
</script>
@endpush
@endpush