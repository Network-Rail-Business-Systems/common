@use(NetworkRailBusinessSystems\Common\Enums\Logo)

@php
    $links = config('common.footer.links', []);
@endphp

<footer class="footer  bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12 col-md-8 p-4">
                <div class="d-flex flex-wrap align-items-center justify-content-center justify-content-md-start">
                    @foreach($links as $label => $link)
                        <div class="mr-3">
                            <a href="{{ route($link) }}">
                                {{ $label }}
                            </a>
                        </div>
                    @endforeach
                </div>
            </div>

            <div class="col-12 col-md-4 text-center text-md-right p-4">
                <img
                    src="{{ Logo::Footer->link() }}"
                    alt="{{ Logo::Footer->alt() }}"
                    height="{{ Logo::Footer->height() }}"
                />
            </div>
        </div>

        <div class="row">
            <div class="col-12 text-center p-2">
                <span>Copyright &copy; {{ date('Y') }} Network Rail</span>
            </div>
        </div>
    </div>
</footer>
