@use(NetworkRailBusinessSystems\Common\Enums\Logo)

@php
    $links = config('common.footer.links');

    foreach ($links as $label => $link) {
        if (is_array($link) === false) {
            $links[$label] = ['link' => route('$link')];
        } else {
            $links[$label]['link'] = route($link['link']);
        }
    }
@endphp

<x-govuk::footer
    licence-logo="{{ asset('images/govuk-logo.svg') }}"
    licence-logo-height="17"
    :meta-links="$links"
>
    <x-slot name="licence">
        Built on the
        <x-govuk::a footer href="{{ route('govuk-ds') }}">
            GOV.UK Design System (opens in a new tab)
        </x-govuk::a>
    </x-slot>

    <x-slot name="logos">
        <img
            src="{{ Logo::Footer->assetPath() }}"
            alt="{{ Logo::Footer->alt() }}"
            height="{{ Logo::Footer->height() }}"
        />
    </x-slot>
</x-govuk::footer>
