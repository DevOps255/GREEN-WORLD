<?php

return [
    [
        'key' => 'greenworld',
        'name' => 'greenworld::app.config.title',
        'info' => 'greenworld::app.config.info',
        'sort' => 1,
    ], [
        'key' => 'greenworld.boutique',
        'name' => 'greenworld::app.config.boutique.title',
        'info' => 'greenworld::app.config.boutique.info',
        'icon' => 'settings/store.svg',
        'sort' => 1,
    ], [
        'key' => 'greenworld.boutique.contact',
        'name' => 'greenworld::app.config.contact.title',
        'info' => 'greenworld::app.config.contact.info',
        'sort' => 1,
        'fields' => [
            [
                'name' => 'phone',
                'title' => 'greenworld::app.config.contact.phone',
                'type' => 'text',
                'default' => '+228 90 00 00 00',
            ], [
                'name' => 'whatsapp',
                'title' => 'greenworld::app.config.contact.whatsapp',
                'info' => 'greenworld::app.config.contact.whatsapp-info',
                'type' => 'text',
                'default' => '22890000000',
            ], [
                'name' => 'email',
                'title' => 'greenworld::app.config.contact.email',
                'type' => 'text',
                'default' => 'contact@votresite.tg',
            ], [
                'name' => 'address',
                'title' => 'greenworld::app.config.contact.address',
                'type' => 'text',
                'default' => 'Kara, Togo',
            ], [
                'name' => 'hours',
                'title' => 'greenworld::app.config.contact.hours',
                'type' => 'text',
                'default' => 'Lundi – samedi, 8h – 18h',
            ],
        ],
    ], [
        'key' => 'greenworld.boutique.social',
        'name' => 'greenworld::app.config.social.title',
        'info' => 'greenworld::app.config.social.info',
        'sort' => 2,
        'fields' => [
            [
                'name' => 'facebook',
                'title' => 'greenworld::app.config.social.facebook',
                'type' => 'text',
            ], [
                'name' => 'instagram',
                'title' => 'greenworld::app.config.social.instagram',
                'type' => 'text',
            ], [
                'name' => 'tiktok',
                'title' => 'greenworld::app.config.social.tiktok',
                'type' => 'text',
            ],
        ],
    ], [
        'key' => 'greenworld.boutique.home',
        'name' => 'greenworld::app.config.home.title',
        'info' => 'greenworld::app.config.home.info',
        'sort' => 3,
        'fields' => [
            [
                'name' => 'hero_title',
                'title' => 'greenworld::app.config.home.hero-title',
                'type' => 'text',
                'default' => 'Les produits Green World',
            ], [
                'name' => 'hero_text',
                'title' => 'greenworld::app.config.home.hero-text',
                'type' => 'text',
                'default' => 'Thés, vitamines et soins du quotidien, chez un revendeur indépendant',
            ], [
                'name' => 'about_title',
                'title' => 'greenworld::app.config.home.about-title',
                'type' => 'text',
                'default' => 'Découvrez notre sélection',
            ], [
                'name' => 'about_text',
                'title' => 'greenworld::app.config.home.about-text',
                'type' => 'textarea',
                'default' => 'Nous revendons des produits de la marque Green World. Chaque produit garde son nom d’origine, pour que vous le reconnaissiez facilement.',
            ],
        ],
    ],
];
