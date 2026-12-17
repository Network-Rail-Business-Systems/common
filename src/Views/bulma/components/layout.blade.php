@props(['view' => null])

@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@if($layoutName !== null && $layoutSection !== null)
    @include($layoutName, [
        'commonContent' => $slot,
        'commonSection' => $layoutSection,
        'commonExtension' => $view,
    ])
@else
    {{ $slot }}

    @if($view !== null)
        @include($view)
    @endif
@endif
