<?php

use App\Enums\BackendPermissionEnum;

return [

    'backend' => [

        [
            'title'       => 'Dashboard',
            'route'       => 'backend.dashboard',
            'url'         => NULL,
            'icon'        => '<i class="ph-light ph-house"></i>',
            'roles'       => [ 'backend' ],
            'permissions' => [ BackendPermissionEnum::MANAGE_BACKEND_DASHBOARD ],
            'child_menus' => [],
        ],
        [
            'title'       => 'Primary Settings',
            'route'       => 'filament.backend.pages.dashboard',
            'url'         => NULL,
            'icon'        => '<i class="ph-light ph-gear""></i>',
            'roles'       => [ 'backend' ],
            'permissions' => [ BackendPermissionEnum::MANAGE_PRIMARY_SETTINGS ],
            'child_menus' => [],
        ],

        [
            'type'  => 'heading',
            'title' => 'Applications',
        ],

        [
            'title'       => 'Submitted Applications',
            'route'       => NULL,
            'url'         => '#',
            'icon'        => '<i class="ph-light ph-files"></i>',
            'roles'       => [ 'backend' ],
            'badge'       => 2,
            'permissions' => [],
            'child_menus' => [

                [
                    'title'       => 'Current Applications',
                    'route'       => 'backend.applications.current',
                    'url'         => NULL,
                    'icon'        => '<i class="ph-light ph-clock"></i>',
                    'roles'       => [ 'backend' ],
                    'permissions' => [],
                    'child_menus' => [],
                ],

                [
                    'title'       => 'Previous Applications',
                    'route'       => 'backend.applications.previous',
                    'url'         => NULL,
                    'icon'        => '<i class="ph-light ph-archive"></i>',
                    'roles'       => [ 'backend' ],
                    'permissions' => [],
                    'child_menus' => [],
                ],
            ],
        ],
    ],

    'applicant' => [

        [
            'title'       => 'Dashboard',
            'route'       => 'applicant.dashboard',
            'url'         => NULL,
            'icon'        => '<i class="ph-light ph-house"></i>',
            'roles'       => [ 'applicant' ],
            'permissions' => [],
            'child_menus' => [],
        ],

        [
            'type'  => 'heading',
            'title' => 'Applications',
        ],

        [
            'title'       => 'Active Application',
            'route'       => NULL,
            'url'         => '#',
            'icon'        => '<i class="ph-light ph-folder-open"></i>',
            'roles'       => [ 'applicant' ],
            'badge'       => 1,
            'permissions' => [],
            'child_menus' => [

                [
                    'title'       => 'New Submission',
                    'route'       => 'applicant.applications.new',
                    'url'         => NULL,
                    'icon'        => '<i class="ph-light ph-plus-circle"></i>',
                    'roles'       => [ 'applicant' ],
                    'permissions' => [],
                    'child_menus' => [],
                ],
            ],
        ],

        [
            'type'  => 'heading',
            'title' => 'History',
        ],

        [
            'title'       => 'Applied Applications',
            'route'       => NULL,
            'url'         => '#',
            'icon'        => '<i class="ph-light ph-clock-counter-clockwise"></i>',
            'roles'       => [ 'applicant' ],
            'permissions' => [],
            'child_menus' => [

                [
                    'title'       => 'Already Applied',
                    'route'       => 'applicant.applications.applied',
                    'url'         => NULL,
                    'icon'        => '<i class="ph-light ph-check-circle"></i>',
                    'roles'       => [ 'applicant' ],
                    'permissions' => [],
                    'child_menus' => [],
                ],
            ],
        ],
    ],
];
