<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="content">
            <p>This page allows you to set a system wide banner which will show for all users on every page.</p>
            <p>Banners should be used for important impending messages, such as outages.</p>
            <p>Do not use banners for one-off messages, or messages only specific people should see.</p>
            <p>Note that banners are not permanent or guaranteed.</p>
            <p>If the system cache is cleared for any reason, the banner will also be wiped.</p>
            <p>Setting a banner will show it immediately.</p>

            <h2>Actions</h2>
            <div class="is-flex is-align-items-center">
                <ul>
                    <li>
                        <form
                            action="{{ route('admin.banner.clear') }}"
                            method="POST"
                        >
                            @csrf
                            @method('DELETE')

                            <button
                                class="button is-ghost p-0"
                                style="height: auto;"
                                type="submit"
                            >Clear the current banner</button>
                        </form>
                    </li>
                </ul>
            </div>

            <hr>
        </div>

        <form
            action="{{ $action }}"
            method="POST"
        >
            @csrf
            @method($method)

            <div class="columns">
                <div class="column is-full-mobile is-half-desktop">
                    @foreach($questions as $question)
                        <x-form-builder::field :field="$question"/>
                    @endforeach
                </div>
            </div>

            <div class="buttons">
                <button
                    class="button is-primary"
                    type="submit"
                >{{ $submitButtonLabel }}</button>

                <a
                    class="button"
                    href="{{ $otherButtonHref }}"
                >{{ $otherButtonLabel }}</a>
            </div>
        </form>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
