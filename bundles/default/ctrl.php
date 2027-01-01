<?php declare(strict_types=1);

register_domain_route_filter(cfg('@domains.landing'));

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

function page_route(string $group, string $name, ?string $url = null): void
{
    route($url ?: "/$group/$name", function() use ($group, $name): void
    {
        render('pages/default', [
            '_view'      => "/$group/$name/",
            'page_group' => $group,
            'page_name'  => $name,
            'page_html'  => get_static_content_html($group . '/' . $name) ?: '',
        ]);
    });
}

route('/explore', function(): void { redirect('/explore/discover'); });
page_route('explore', 'discover');
page_route('explore', 'features');
page_route('explore', 'pricing');
page_route('explore', 'help');

route('/custom', function(): void { redirect('/custom/what'); });
page_route('custom', 'what');
page_route('custom', 'who');
page_route('custom', 'examples');
page_route('custom', 'talk');

// ---{ Contact }---

route('/contact', function(): void
{
    render('contact/default', [ '_view' => '/contact/' ]);
});

// ---{ Legal pages }---

route([
    '/<pageName:privacy>',
    '/<pageName:privacy>/<mode>',
    '/<pageName:terms>',
    '/<pageName:terms>/<mode>',
], function(string $pageName, ?string $mode = null): void
{
    $pageName = 'legal/' . $pageName;

    if ($mode === 'raw') {
        if (!($raw = get_static_content_raw($pageName))) throw_404("Invalid page name.");
        header('Content-Type: text/plain; charset=utf-8');
        echo $raw;
        close();
    }

    render('pages/legal', [
        '_view'     => '/' . $pageName . '/',
        'page_html' => get_static_content_html($pageName) ?: throw_404("Invalid page name."),
    ]);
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











route('/features', function(): void
{
    render('pages/features', [ '_view' => 'features' ]);
});

route('/get', function(): void
{
    render('pages/get', [ '_view' => 'get' ]);
});





route([
    '/account/delete',
    '/privacy/delete',
], function(): void
{
    redirect('/contact');
});

clear_route_filters();
