<?php declare(strict_types=1);

register_domain_route_filter(cfg('@domains.landing'));

route('/', function(): void
{
    if ($m = get_nullable_str('m')) redirect('/m/' . $m);
    if ($q = get_nullable_str('q')) redirect('/m', [ 'q' => $q ]);

    if (($lat = get_nullable_str('lat')) && ($lon = get_nullable_str('lon'))) {
        redirect('/m', [ 'q' => $lat . ',' . $lon ]);
    }

    if ($localeCode = get('lang')) {
        set_current_app_locale($localeCode);
        redirect('?/');
    }

    render('home', [ '_view' => 'home' ]);
});

route('/features', function(): void
{
    render('pages/features', [ '_view' => 'features' ]);
});

route('/get', function(): void
{
    render('pages/get', [ '_view' => 'get' ]);
});

route('/privacy', function(): void
{
    render('pages/privacy', [ '_view' => 'privacy' ]);
});

route('/terms', function(): void
{
    render('pages/terms', [ '_view' => 'terms' ]);
});

route([
    '/account/delete',
    '/privacy/delete',
], function(): void
{
    redirect('/contact');
});

route('/contact', function(): void
{
    render('pages/contact', [ '_view' => 'contact' ]);
});

clear_route_filters();
