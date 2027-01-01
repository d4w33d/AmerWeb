<?php declare(strict_types=1);

register_domain_route_filter(cfg('@domains.landing'));

// ---{ Home }---

route('/', function(): void
{
    if ($localeCode = get('lang')) {
        set_current_app_locale($localeCode);
        redirect('?/');
    }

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

// ---{ Get }---

route([
    '/get',
    '/get/<lang>',
], function(?string $lang = null): void
{
    if ($lang) {
        foreach (get_app_locales() as $locale) {
            if ($locale->language->code2 !== $lang) continue;
            set_current_app_locale($locale->code);
            redirect('/get');
        }
        redirect('/get');
    }

    $factName = get_nullable_str('fact');
    $fact = ($factName ? get_fun_fact($factName) : null) ?: get_random_fun_fact();

    render('get/default', [
        '_view' => '/get/',
        'fact'  => $fact,
    ]);
});

// ---{ Content }---

route('/explore', function(): void { redirect('/explore/discover'); });
static_page_route(url: '/explore/discover', name: 'explore-discover');
static_page_route(url: '/explore/features', name: 'explore-features');
static_page_route(url: '/explore/pricing',  name: 'explore-pricing');
static_page_route(url: '/explore/help',     name: 'explore-help');

route('/custom', function(): void { redirect('/custom/what'); });
static_page_route(url: '/custom/what',     name: 'custom-what');
static_page_route(url: '/custom/who',      name: 'custom-who');
static_page_route(url: '/custom/examples', name: 'custom-examples');
static_page_route(url: '/custom/talk',     name: 'custom-talk');

static_page_route(url: '/privacy', view: '/legal/privacy/', name: 'legal-privacy');
static_page_route(url: '/terms',   view: '/legal/terms/',   name: 'legal-terms');

// ---{ Contact }---

route('/contact', function(): void
{
    render('contact/default', [ '_view' => '/contact/' ]);
});

route('/privacy/matomo/opt-out', function(): void
{
    render('pages/matomo-opt-out');
});

// ---{ URL Shortener }---

route([
    '/s/<slug>',
    '/s/<slug>/<trackingCode>'
], function(string $slug, ?string $trackingCode = null): void
{
    if (!($shortUrl = get_short_url($slug))) throw_404("Invalid short URL");
    if ($shortUrl->isExpired()) throw_404("Short URL is expired");
    add_short_url_access($shortUrl, trackingCode: $trackingCode);
    redirect($shortUrl->getUrl());
});

route([
    '/account/delete',
    '/privacy/delete',
], function(): void
{
    redirect('/contact');
});

clear_route_filters();