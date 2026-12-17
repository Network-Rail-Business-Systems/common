@php
    $request = request();
    $request->user = $user;

    $roles = collect($roles->toArray($request))
         ->map(function ($role) {
             return (object) $role;
         });
@endphp

<x-common::layout>
    <div class="col-12">
        <div class="d-flex justify-content-between flex-wrap">
            <h1 class="mb-4 font-weight-bold">{{ $title }}</h1>
        </div>
    </div>

    <div class="col-12">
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

        <div class="table-responsive">
            <table class="table w-100">
                <caption class="text-left" style="caption-side: top;">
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
                        <tr>
                            <td>{{ $role->name }} </td>
                            <td>
                                <button class="btn p-0">
                                    <span class="badge {{ $role->colour === 'blue' ? 'badge-info' : 'badge-light' }} p-2">
                                        {{ $role->status }}
                                    </span>
                                </button>
                            </td>
                            <td class="text-right">
                                <form
                                    action="{{ $role->link }}"
                                    method="POST"
                                >
                                    @csrf

                                    <button
                                        class="btn btn-link"
                                        type="submit"
                                    >
                                        <span>
                                            {{ $role->action }} role
                                        </span>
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

    @if(isset($view) === true)
        @include($view)
    @endif
</x-common::layout>
