@php
    $layoutName = config('common.layout.name');
    $layoutSection = config('common.layout.section');
@endphp

@extends($layoutName)

@section($layoutSection)
    <div class="card">
        <div class="card-body p-5">
            @yield('before-main')

            @yield('main')

            @yield('after-main')
        </div>
    </div>
@endsection
