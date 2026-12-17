@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');

    $views = config('common.layout.views', []);
    $routeName = request()->route()?->getName();
    $view = $views[$routeName] ?? null;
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
