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

<div class="card">
    <div class="card-body p-5">
        @yield('before-main')

        @yield('main')

        @yield('after-main')
    </div>
</div>

@if($layoutSection !== null)
    @endsection
@endif
