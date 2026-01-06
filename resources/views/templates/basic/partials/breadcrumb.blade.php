<section class="breadcrumb">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">



                <div class="breadcrumb__wrapper d-flex justify-content-center align-items-center gap-5">

                    @if (isset($titleImage))
                        <div class="rounded-circle bg-white d-flex justify-content-center align-items-center" style="width:120px;height:120px">
                            <img src="{{$titleImage}}"
                                alt="{{$pageTitle}}" style="width: 80px">
                        </div>
                    @endif
                    <h3 class="breadcrumb__title mb-0">{{ __($pageTitle) }}</h3>
                </div>


            </div>
        </div>
    </div>
</section>
