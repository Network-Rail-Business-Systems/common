@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@if($layoutName !== null && $layoutSection !== null)
    @include($layoutName, [
        'commonContent' => $slot,
        'commonSection' => $layoutSection,
        'commonBeforeMain' => $__env->yieldContent('before-main'),
        'commonAfterMain' => $__env->yieldContent('after-main'),
    ])
@else
    {{ $slot }}
@endif
