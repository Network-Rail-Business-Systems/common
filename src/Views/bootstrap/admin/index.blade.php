<x-common::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
        <section>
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
        </section>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
