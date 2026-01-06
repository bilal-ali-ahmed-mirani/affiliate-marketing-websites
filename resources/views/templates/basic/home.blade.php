@extends($activeTemplate . 'layouts.frontend')
@section('content')

    @include($activeTemplate . 'sections.banner')

    {{-- @if (isset($sections->secs) && $sections->secs != null)
        @foreach (json_decode($sections->secs) as $sec)
            @include($activeTemplate . 'sections.' . $sec)
            @endforeach
            @endif --}}

            @include($activeTemplate . 'sections.coupons')
            @include($activeTemplate . 'sections.work_process')
            @include($activeTemplate . 'sections.stores')
            {{-- @include($activeTemplate . 'sections.testimonials') --}}
            {{-- @include($activeTemplate . 'sections.cta_section') --}}
            {{-- @include($activeTemplate . 'sections.benefit_section') --}}
            @include($activeTemplate . 'sections.faq_section')
            @include($activeTemplate . 'sections.blog')

@endsection
