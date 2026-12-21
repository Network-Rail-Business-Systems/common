@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@extends($layoutName !== null ? $layoutName : 'common::fallback-layout')

@if($layoutSection !== null)
    @section($layoutSection)
@endif

@yield('before-main')

@yield('main')

@yield('after-main')

@if($layoutSection !== null)
    @endsection
@endif
