@use(NetworkRailBusinessSystems\Common\Enums\Logo)

@php
    $links = config('common.footer.links', []);
@endphp

<footer class="footer">
    <div class="container is-fullhd">
        <div class="columns is-mobile is-multiline">
            <div class="column is-two-thirds-desktop is-two-thirds-tablet is-full-mobile">
                <div class="level">
                    <div class="level-left">
                        @foreach($links as $label => $link)
                            <div class="level-item">
                                <a href="{{ $link['link'] }}" class="has-text-white">
                                    {{ $label }}
                                </a>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="column is-one-third-desktop is-one-third-tablet is-full-mobile footer-message">
                <img
                    src="{{ Logo::Footer->link() }}"
                    alt="{{ Logo::Footer->alt() }}"
                    height="{{ Logo::Footer->height() }}"
                />
            </div>
        </div>
    </div>
</footer>
