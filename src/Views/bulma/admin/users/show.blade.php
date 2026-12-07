@php
    $roles = collect($roles->resolve(request()))
        ->map(function ($role) {
            return (object) $role;
        });
@endphp

<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="content">
            <p>This page allows you to manage this User.</p>

            <h2>Actions</h2>

            <ul>
                @if(Route::has('impersonate') === true)
                    @canImpersonate
                        @canBeImpersonated($user)
                            <li>
                                <a href="{{ route('impersonate', $user) }}">
                                    Impersonate this User
                                </a>
                            </li>
                        @endCanBeImpersonated
                    @endCanImpersonate
                @endif

                <li>
                    <a href="{{ route('admin.users.actions', $user) }}">
                        View actions performed by this User
                    </a>
                </li>

                <li>
                    <a href="{{ route('admin.users.activities', $user) }}">
                        View activity log for this User
                    </a>
                </li>
            </ul>

            <hr>
        </div>

        <div class="table-container">
            <table class="table is-fullwidth">
                <caption class="subtitle has-text-left">
                    Roles
                </caption>

                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Status</th>
                        <th></th>
                    </tr>
                </thead>

                <tbody>
                    @forelse($roles as $role)
                        @php
                            $hasRole = $user->hasRole($role->name);
                        @endphp

                        <tr>
                            <td>{{ $role->name }}</td>
                            <td>
                                <span class="tag is-{{ $role->colour }}">
                                    {{ $hasRole ? 'Active' : 'Inactive' }}
                                </span>
                            </td>
                            <td class="has-text-right">
                                <form
                                    action="{{ $role->link }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        class="button is-text"
                                        type="submit"
                                    >
                                        <span>{{ $role->action }} Role</span>
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3">
                                No Roles found
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-common::layout>
