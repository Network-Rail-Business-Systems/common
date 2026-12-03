<x-common::layout>
    <div class="column is-full">
        <h1 class="title mb-3">{{ $title }}</h1>
    </div>

    <div class="column is-full">
        <div class="content">
            <p>From this page you can manage various parts of the system.</p>
            <p>Select from one of the following options:</p>

            <ul>
                @can(config('support-page.permission'))
                    <li>
                        <a href="{{ route('admin.support-page.index') }}">
                            Manage support page
                        </a>
                    </li>
                @endcan

                @can(config('common.permissions.manage_banner'))
                    <li>
                        <a href="{{ route('admin.banner.create') }}">
                            Manage system banner
                        </a>
                    </li>
                @endcan

                @can(config('common.permissions.manage_users'))
                    <li>
                        <a href="{{ route('admin.users.index') }}">
                            Manage Users and Roles
                        </a>
                    </li>
                @endcan
            </ul>
        </div>
    </div>
</x-common::layout>
