<?php

namespace NetworkRailBusinessSystems\Common\Controllers;

use AnthonyEdmonds\LaravelFormBuilder\Helpers\Field;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use NetworkRailBusinessSystems\Common\Finders\UserFinder;
use NetworkRailBusinessSystems\Common\FormRequests\ImportUserRequest;
use NetworkRailBusinessSystems\Common\Helpers\Csv;
use NetworkRailBusinessSystems\Common\Models\User;
use NetworkRailBusinessSystems\Common\ResourceCollections\UserRoleCollection;
use NetworkRailBusinessSystems\DirectoryLink\Exceptions\NotInDirectoryException;
use Spatie\Permission\Models\Role;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class UserController extends Controller
{
    public function __construct()
    {
        app()->bind(User::class, config('common.models.user'));
    }

    public function index(): View
    {
        $userModel = $this->newUserModel();

        $this->authorize(
            config('common.permissions.manage_users'),
            $userModel,
        );

        return view(
            config('common.views.admin.users.index') ?? 'common::admin.users.index',
            [
                'breadcrumbs' => [
                    'Admin' => route('admin.index'),
                    'Users' => route('admin.users.index'),
                ],
                'finder' => UserFinder::find(),
                'title' => 'Manage Users',
            ],
        );
    }

    public function create(): View
    {
        $this->authorize(
            config('common.permissions.manage_users'),
            $this->newUserModel(),
        );

        return view(
            config('common.views.admin.users.create') ?? 'common::admin.users.create',
            [
                'action' => route('admin.users.create'),
                'back' => route('admin.users.index'),
                'fields' => [
                    Field::input('email', 'What is their e-mail address?')
                        ->setHint('Enter their complete e-mail address including the domain')
                        ->setWidth(20),
                ],
                'title' => 'Import User',
            ],
        );
    }

    public function store(ImportUserRequest $request): RedirectResponse
    {
        $this->authorize(
            config('common.permissions.manage_users'),
            $this->newUserModel(),
        );

        $userModel = $this->newUserModel();

        try {
            $user = $userModel::importFromDirectory(
                $request->input('email'),
                'mail',
            );
        } catch (NotInDirectoryException $exception) {
            flash()->error('Enter the e-mail of a person with a Network Rail account');

            return redirect()->route('admin.users.create');
        }

        flash()->success("The account for $user->name was successfully created");

        return redirect()->route('admin.users.show', $user);
    }

    public function show(User $user): View
    {
        $this->authorize(
            config('common.permissions.manage_users'),
            $user,
        );

        return view(
            config('common.views.admin.users.show') ?? 'common::admin.users.show',
            [
                'breadcrumbs' => [
                    'Admin' => route('admin.index'),
                    'Users' => route('admin.users.index'),
                    $user->name => route('admin.users.show', $user),
                ],
                'roles' => UserRoleCollection::make(
                    Role::query()->get(),
                ),
                'title' => "Manage $user->name",
                'user' => $user,
            ],
        )
                ->with($this->showWiths($user));
    }

    public function export(): BinaryFileResponse
    {
        $userModel = $this->newUserModel();

        $this->authorize(
            config('common.permissions.manage_users'),
            $userModel,
        );

        return Csv::export(
            mb_strtolower(config('app.acronym')) . '_users.csv',
            $this->exportQuery()->get(),
        );
    }

    protected function exportQuery(): Builder
    {
        $finder = new UserFinder();
        $userModel = $this->newUserModel();

        return DB::table('users AS results')
            ->select([
                'results.id AS id',
                DB::raw('MAX(results.name) AS name'),
                DB::raw('MAX(results.email) AS email'),
                DB::raw('MAX(results.updated_at) AS last_login'),
                DB::raw('GROUP_CONCAT(roles.name, ",") AS roles'),
            ])
            ->leftJoin(
                'model_has_roles',
                'model_has_roles.model_id',
                '=',
                'results.id',
            )
            ->leftJoin(
                'roles',
                'roles.id',
                '=',
                'model_has_roles.role_id',
            )
            ->whereExists(
                $userModel::query()
                    ->index(
                        $finder->currentSearch,
                        $finder->currentFilter,
                    )
                    ->whereColumn('users.id', '=', 'results.id'),
            )
            ->groupBy('results.id')
            ->orderBy('results.name');
    }

    protected function newUserModel(): User
    {
        /** @var class-string<User> $userClass */
        $userClass = config('common.models.user');
        return new $userClass();
    }

    protected function showWiths(User $user): array
    {
        return [];
    }
}
