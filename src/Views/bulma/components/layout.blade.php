@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@if($layoutName !== null && $layoutSection !== null)
    @include($layoutName, [
        'commonContent' => $slot,
        'commonSection' => $layoutSection,
    ])

    @yield('after-main')
@else
    {{ $slot }}

    @yield('after-main')
@endif
