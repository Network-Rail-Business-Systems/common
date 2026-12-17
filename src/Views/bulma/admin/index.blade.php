<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="content">
            <p>From this page you can manage various parts of the system.</p>
            <p>Select from one of the following options:</p>

            <ul>
                @foreach($links as $label => $link)
                    @if($link['permission'] !== null)
                        @can($link['permission'])
                    @endif

                    <li>
                        <a href="{{ $link['route'] }}">{{ $label }}</a>
                    </li>

                    @if($link['permission'] !== null)
                        @endcan
                    @endif
                @endforeach
            </ul>
        </div>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
