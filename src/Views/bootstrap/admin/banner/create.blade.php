<x-common::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div class="content">
                <div class="row">
                    <section class="col-12 col-md-8">
                        <p>This page allows you to set a system wide banner which will show for all users on every
                            page.</p>
                        <p>Banners should be used for important impending messages, such as outages.</p>
                        <p>Do not use banners for one-off messages, or messages only specific people should see.</p>
                        <p>Note that banners are not permanent or guaranteed.</p>
                        <p>If the system cache is cleared for any reason, the banner will also be wiped.</p>
                        <p>Setting a banner will show it immediately.</p>
                    </section>
                </div>

                <div class="row">
                    <section class="col-12 col-md-8">
                        <h2>Actions</h2>
                        <div class="d-flex align-items-center">
                            <ul>
                                <li>
                                    <form
                                        action="{{ route('admin.banner.clear') }}"
                                        method="POST"
                                    >
                                        @csrf
                                        @method('DELETE')

                                        <button
                                            class="btn btn-link p-0"
                                            type="submit"
                                        >Clear the current banner
                                        </button>
                                    </form>
                                </li>
                            </ul>
                        </div>
                    </section>
                </div>

                <hr>
                <div class="row">
                    <section class="col-12 col-md-8">
                        <form
                            action="{{ $action }}"
                            method="POST"
                        >
                            @csrf
                            @method($method)

                            @foreach($questions as $question)
                                <x-form-builder::field :field="$question"/>
                            @endforeach

                            <div>
                                <button
                                    class="btn btn-primary"
                                    type="submit"
                                >{{ $submitButtonLabel }}</button>

                                <a
                                    class="btn btn-secondary"
                                    href="{{ $otherButtonHref }}"
                                >{{ $otherButtonLabel }}</a>
                            </div>
                        </form>
                    </section>
                </div>
            </div>
        </section>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
