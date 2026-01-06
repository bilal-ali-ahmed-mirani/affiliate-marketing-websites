  <div class="col-xl-3 col-lg-4" style="width: 270px; margin-top:20px; margin-left:70px;">
      <div class="campaign-sidebar">
          <div class="sidebar-item">
              <h5 class="sidebar-item__title">@lang('Searching for')</h5>
              <form action="" class="search-form">
                  <input type="text" name="search" value="" class="form--control"
                      placeholder="Search website...">
                  <button class="search-form__icon" type="button">
                      <i class="las la-search"></i>
                  </button>

              </form>
              <h5 style="margin-top:20px">Recent Posts</h5>
          </div>



           <div class="sidebar-item">
                            <h5 class="sidebar-item__title">@lang('Categories')</h5>
                            <div class="sidebar-item__content">
                                <div class="sidebar-item__text">
                                    <div class="form--check">
                                        <input class="form-check-input sortCategory" type="checkbox" name="category" id="category-all" {{ isset($categoryId) ? '' : 'checked' }}>
                                        <label class="form-check-label" for="category-all">@lang('All') </label>
                                        {{-- <label class="form-check-label" for="category-all">@lang('All') ({{ $coupons->categories->count() }})</label> --}}
                                    </div>
                                </div>