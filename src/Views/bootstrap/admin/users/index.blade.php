<x-common::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
        <section>
            <div class="d-flex justify-content-end mb-3">
                <a
                    class="btn btn-secondary mr-2"
                    href="{{ route('admin.users.export') }}"
                >Export</a>

                <a
                    class="btn btn-primary"
                    href="{{ route('admin.users.create') }}"
                >Import User</a>
            </div>

            <div class="table-responsive">
                <table class="table w-100">
                    <caption class="sr-only">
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
                                <td class="text-right">
                                    <div class="d-flex justify-content-end">
                                        <a
                                            class="btn btn-secondary mr-2"
                                            href="{{ route('admin.users.show', $user) }}"
                                        >
                                            <i class="fas fa-edit"></i>
                                            Edit
                                            <span class="sr-only">
                                                {{ $user->name }}
                                            </span>
                                        </a>

                                        @if(Route::has('impersonate'))
                                            <a
                                                class="btn btn-info"
                                                href="{{ route('impersonate', $user) }}"
                                            >
                                                <i class="fas fa-mask"></i>
                                                Impersonate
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
        </section>
    </div>

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
