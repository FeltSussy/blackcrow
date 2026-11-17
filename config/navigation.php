<?php

return [
    'items' => [
        [
            'label' => 'Главная',
            'route' => 'admin.dashboard',
            'icon' => 'dashboard',
        ],
        [
            'label' => 'Новости',
            'route' => 'admin.articles.index',
            'icon' => 'news',
        ],
        [
            'label' => 'Продукция',
            'route' => null,
            'icon' => 'products',
        ],
        [
            'label' => 'Главный баннер',
            'route' => null,
            'icon' => 'banner',
        ],
        [
            'label' => 'Города',
            'route' => null,
            'icon' => 'cities',
        ],
        [
            'label' => 'Менеджеры',
            'route' => null,
            'icon' => 'managers',
        ],
    ]
];