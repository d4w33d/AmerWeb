<?php declare(strict_types=1);

function get_public_url(string $url): string
{
    return rtrim(get_http_scheme() . cfg('@domains.landing') . '/' . ltrim($url, '/'), '/');
}

function get_nav_items(): object
{
    return (object) [
        'main' => [
            (object) [ 'url' => url('/explore'), 'label' => t("Explore Amer"),    'desc' => t("For sailors"),                     'view' => [ '/explore/' ] ],
            (object) [ 'url' => url('/custom'),  'label' => t("Custom projects"), 'desc' => t("For work, science & good causes"), 'view' => [ '/custom/' ]  ],
        ],
        'sub' => [
            (object) [
                'view'  => [ '/explore/' ],
                'items' => [
                    (object) [ 'url' => url('/explore/discover'), 'label' => t("Discover Amer"), 'view' => '/explore/discover/' ],
                    (object) [ 'url' => url('/explore/features'), 'label' => t("Features"),      'view' => '/explore/features/' ],
                    (object) [ 'url' => url('/explore/pricing'),  'label' => t("Pricing"),       'view' => '/explore/pricing/'  ],
                    (object) [ 'url' => url('/explore/help'),     'label' => t("Help & FAQ"),    'view' => '/explore/help/'     ],
                ],
            ],
            (object) [
                'view'  => [ '/custom/' ],
                'items' => [
                    (object) [ 'url' => url('/custom/what'),     'label' => t("What we do"),              'view' => '/custom/what/'     ],
                    (object) [ 'url' => url('/custom/who'),      'label' => t("Who we work with"),        'view' => '/custom/who/'      ],
                    (object) [ 'url' => url('/custom/examples'), 'label' => t("Examples & capabilities"), 'view' => '/custom/examples/' ],
                    (object) [ 'url' => url('/custom/talk'),     'label' => t("Let's talk"),              'view' => '/custom/talk/'     ],
                ],
            ],
        ],
        'footer' => [
            (object) [ 'url' => url('/privacy'), 'label' => t("Privacy"), 'view' => '/privacy/' ],
            (object) [ 'url' => url('/terms'),   'label' => t("Terms"),   'view' => '/terms/'   ],
            (object) [ 'url' => url('/contact'), 'label' => t("Contact"), 'view' => '/contact/' ],
        ],
    ];
}
