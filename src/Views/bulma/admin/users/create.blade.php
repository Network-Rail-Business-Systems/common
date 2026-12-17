<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <form
            action="{{ $action }}"
            method="POST"
        >
            @csrf

            @foreach($fields as $field)
                <x-form-builder::field :field="$field" />
            @endforeach

            <div class="buttons">
                <button
                    class="button is-primary"
                    type="submit"
                >Import</button>

                <a
                    class="button"
                    href="{{ $back }}"
                >Cancel and back</a>
            </div>
        </form>
    </div>

    @yield('after-main')
</x-common::layout>
