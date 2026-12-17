<?php

use NetworkRailBusinessSystems\Common\Controllers\AdminController;
use NetworkRailBusinessSystems\Common\Controllers\UserController;
use NetworkRailBusinessSystems\Common\Controllers\UserRoleController;
use NetworkRailBusinessSystems\Common\Policies\UserPolicy;
use Spatie\Permission\Models\Permission as PermissionModel;
use Spatie\Permission\Models\Role as RoleModel;

return [
    /** Which controllers to use */
    'controllers' => [
        'admin' => AdminController::class,
        'role' => UserRoleController::class,
        'user' => UserController::class,
    ],

    /** Which enums to use */
    'enums' => [
        'permissions' => 'Permission::class',
        'roles' => 'Role::class',
    ],

    /** The path to the main landing page */
    'home' => '/home',

    /** Which models to use */
    'models' => [
        'permission' => PermissionModel::class,
        'role' => RoleModel::class,
        'user' => 'User::class',
    ],

    /** Which Permissions to use; replace with your own Permission::AccessAdmin implementations */
    'permissions' => [
        'access_admin' => 'access_admin',
        'impersonate' => 'impersonate',
        'manage_banner' => 'manage_banner',
        'manage_users' => 'manage_users',
    ],

    /** Which policies to use */
    'policies' => [
        'user' => UserPolicy::class,
    ],

    /**
     * Which view templates to use, currently supports:
     * ¬ bootstrap
     * ¬ bulma
     * ¬ govuk
     */
    'template' => 'govuk',

    /**
     * Optional parent layout used by the Bulma and Bootstrap templates.
     * name: Blade view to extend.
     * section: Layout section to render content into.
     */
    'layout' => [
        'name' => null,
        'section' => null,
    ],

    /** Custom Blade views to include for specific routes without overriding the original views. */
    'views' => [
        'admin' => [
            'banner' => [
                'create' => null,
            ],
            'users' => [
                'create' => null,
                'index' => null,
                'show' => null,
            ],
        ],
        'privacy' => null,
    ],

    /** A list of personally identifiable information held in this system */
    'privacy' => [
        'Browser session information',
        'E-mail address',
        'Name',
    ],

    'admin' => [
        'Manage support page' => [
            'permission' => 'config:support-page.permission',
            'route' => 'admin.support-page.index',
        ],
        'Manage system banner' => [
            'permission' => 'config:common.permissions.manage_banner',
            'route' => 'admin.banner.create',
        ],
        'Manage Users and Roles' => [
            'permission' => 'config:common.permissions.manage_users',
            'route' => 'admin.users.index',
        ],
    ],

    'footer' => [
        'links' => [
            'Privacy and cookies' => 'privacy',
            'Help and support' => 'support-page.show',
        ],
    ],
];
