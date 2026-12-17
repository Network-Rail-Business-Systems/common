<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="buttons is-justify-content-flex-end">
            <a
                class="button"
                href="{{ route('admin.users.export') }}"
            >Export</a>

            <a
                class="button is-primary"
                href="{{ route('admin.users.create') }}"
            >Import User</a>
        </div>

        <div class="table-container">
            <table class="table is-fullwidth">
                <caption class="is-sr-only">
                    {{ $finder->caption }}
                </caption>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>E-mail</th>
                        <th>Roles</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($finder->results as $user)
                        <tr>
                            <td>{{ $user->name }}</td>
                            <td>{{ $user->email }}</td>
                            <td>{{ $user->roles->pluck('name')->join(', ') }}</td>
                            <td class="has-text-right">
                                <div class="buttons is-justify-content-flex-end">
                                    <a
                                        class="button"
                                        href="{{ route('admin.users.show', $user) }}"
                                    >
                                        <span class="icon">
                                            <i class="fas fa-edit"></i>
                                        </span>

                                        <span>Edit</span>

                                        <span class="is-sr-only">
                                            {{ $user->name }}
                                        </span>
                                    </a>

                                    @if(Route::has('impersonate'))
                                        <a
                                            class="button is-info"
                                            href="{{ route('impersonate', $user) }}"
                                        >
                                            <span class="icon">
                                                <i class="fas fa-mask"></i>
                                            </span>

                                            <span>Impersonate</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">
                                No Users found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <x-laravel-find::search-bar :finder="$finder"/>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
