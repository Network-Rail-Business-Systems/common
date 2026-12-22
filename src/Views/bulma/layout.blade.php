@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@extends($layoutName)

@section($layoutSection)
    @yield('before-main')

    @yield('main')

    @yield('after-main')
@endsection
