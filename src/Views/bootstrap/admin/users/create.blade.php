<x-common::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div class="content">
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
                    class="btn btn-primary"
                    type="submit"
                >Import</button>

                <a
                    class="button"
                    href="{{ $back }}"
                >Cancel and back</a>
            </div>
        </form>
            </div>
            </section>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
