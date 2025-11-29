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
                                    <th>@lang('Campaigns')</th>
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
                                                    <img class="plugin_bg" src="{{ getImage(getFilePath('store') . '/' . $store->thumbnail, getFileSize('store')) }}" alt="@lang('image')">
                                                </div>
                                                <span class="name">{{ __($store->name) }}</span>
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ $store->home_url }}" target="_blank">
                                                <span class="text--small">{{ str_limit($store->home_url, 30) }}</span>
                                            </a>
                                        </td>
                                        <td>{{ $store->campaigns_count }}</td>
                                        <td>
                                            @if($store->featured_store)
                                                <span class="badge badge--success">@lang('Yes')</span>
                                            @else
                                                <span class="badge badge--dark">@lang('No')</span>
                                            @endif
                                        </td>
                                        <td>
                                            @php echo $store->statusBadge; @endphp
                                        </td>
                                        <td>
                                            <div class="button--group">
                                                <button type="button" class="btn btn-outline--primary btn-sm editButton" 
                                                    data-store="{{ $store }}"
                                                    data-thumbnail="{{ getImage(getFilePath('store') . '/' . $store->thumbnail, getFileSize('store')) }}"
                                                    data-og_image="{{ $store->og_image ? getImage(getFilePath('store') . '/' . $store->og_image, getFileSize('store')) : '' }}">
                                                    <i class="las la-pen"></i> @lang('Edit')
                                                </button>

                                                <button class="btn btn-sm btn-outline--info confirmationBtn"
                                                    data-question="@lang('Are you sure to toggle featured status?')"
                                                    data-action="{{ route('admin.store.featured', $store->id) }}">
                                                    <i class="las la-star"></i> 
                                                    {{ $store->featured_store ? __('Unfeature') : __('Feature') }}
                                                </button>

                                                @if ($store->status == Status::DISABLE)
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
                                    <x-image-uploader class="w-100" type="store" image="" :required=false />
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
                                <div class="form-group">
                                    <label>@lang('OG Image')</label>
                                    <x-image-uploader class="w-100" type="store" image="" name="og_image" :required=false />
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
<script>
    (function($) {
        "use strict"

        let modal = $('#storeModal');
        
        $('.createButton').on('click', function() {
            modal.find('.modal-title').text(`@lang('Add New Store')`);
            modal.find('form').attr('action', `{{ route('admin.store.store', '') }}`);
            modal.find('[name="featured_store"]').bootstrapToggle('off');
            modal.modal('show');
        });

        $('.editButton').on('click', function() {
            var store = $(this).data('store');
            modal.find('.modal-title').text(`@lang('Update Store')`);
            modal.find('form').attr('action', `{{ route('admin.store.store', '') }}/${store.id}`);
            
            // Basic info
            modal.find('[name=name]').val(store.name);
            modal.find('[name=slug]').val(store.slug);
            modal.find('[name=description]').val(store.description);
            modal.find('[name=home_url]').val(store.home_url);
            modal.find('[name=affiliate_url]').val(store.affiliate_url);
            
            // Featured status
            if(store.featured_store == 1) {
                modal.find('[name="featured_store"]').bootstrapToggle('on');
            } else {
                modal.find('[name="featured_store"]').bootstrapToggle('off');
            }

            // Thumbnail
            modal.find('.image-upload-preview').attr('style', `background-image: url(${$(this).data('thumbnail')})`);
            
            // SEO data
            if(store.meta_keywords) {
                var keywords = store.meta_keywords.split(',');
                modal.find('[name="meta_keywords[]"]').val(keywords).trigger('change');
            }
            modal.find('[name=meta_description]').val(store.meta_description);
            
            // OG Image
            var ogImage = $(this).data('og_image');
            if(ogImage) {
                modal.find('.og-image-upload-preview').attr('style', `background-image: url(${ogImage})`);
            }

            modal.modal('show');
        });

        var defaultImage = `{{ getImage(getFilePath('store'), getFileSize('store')) }}`;
        modal.on('hidden.bs.modal', function() {
            modal.find('.image-upload-preview').attr('style', `background-image: url(${defaultImage})`);
            modal.find('.og-image-upload-preview').attr('style', `background-image: url(${defaultImage})`);
            modal.find('form')[0].reset();
            modal.find('[name="meta_keywords[]"]').val(null).trigger('change');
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