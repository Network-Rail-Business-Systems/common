@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@if($layoutName !== null)
    @extends($layoutName)
@endif

@if($layoutSection !== null)
    @section($layoutSection)
@endif

@yield('before-main')

@yield('main')

@yield('after-main')

@if($layoutSection !== null)
    @endsection
@endif
