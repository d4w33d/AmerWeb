<?php declare(strict_types=1);

register_domain_route_filter(cfg('@domains.console'));

route('/', function(): void
{
    assert_static_user_logged_in(':login');

    render('@console/default', [ '_view' => '/console/dashboard/' ]);
});

route('/license-keys', function(): void
{
    assert_static_user_logged_in(':login');

    render('@console/license-keys/default', [
        '_view'                  => '/console/license-keys/',
        'license_keys'           => get_license_keys(),
        'invalid_grant_requests' => get_grant_requests(invalidLicenseKey: true),
    ]);
});

route([
    '/license-keys/new',
    '/license-keys/<licenseKey>',
], function(?string $licenseKey = null): void
{
    assert_static_user_logged_in(':login');

    if ($licenseKey && !($licenseKey = get_license_key($licenseKey))) throw new Microbe_NotFound_Exception("License Key not found");

    ($form = form())
        ->setUrl('.')
        ->setMethod('post')
        ->addButton(label: $licenseKey ? t("Save License Key") : t("Create License Key"));

    if (!$licenseKey) {
        $form
            ->addGroup()
                ->setLabel(t("Key Format"))
                ->addField(Microbe_Form_Field::T_TEXT)
                    ->setName('prefix')
                    ->setLabel(t("Key Prefix"))
                    ->setPlaceholder('(auto)')
                    ->setMinLength(4)
                    ->setMaxLength(4)
                    ->getParent()
                ->addField(Microbe_Form_Field::T_TEXT)
                    ->setName('suffix')
                    ->setLabel(t("Key Suffix"))
                    ->setPlaceholder('(auto)')
                    ->setMinLength(4)
                    ->setMaxLength(4)
                    ->getParent()
                ->getParent();
    }

    $form
        ->addGroup()
            ->setLabel(t("Target"))
            ->addField(Microbe_Form_Field::T_TEXT)
                ->setName('target')
                ->setLabel(t("Target Description"))
                ->setPlaceholder(t("(anybody)"))
                ->setDefaultValue($licenseKey, 'getTarget')
                ->getParent()
            ->getParent()
        ->addGroup()
            ->setLabel(t("Limits"))
            ->addField(Microbe_Form_Field::T_NUMBER)
                ->setName('usage_limit')
                ->setLabel(t("Usage Limit"))
                ->setPlaceholder('∞')
                ->setDefaultValue($licenseKey, 'getUsageLimit')
                ->getParent()
            ->addField(Microbe_Form_Field::T_DATE)
                ->setName('expires_at')
                ->setLabel(t("Expires At"))
                ->setDefaultValue($licenseKey, 'getExpiresAt')
                ->getParent()
            ->getParent();

    if (!is_post()) {
        render('@console/license-keys/edit', [
            '_view'                   => '/console/license-keys/',
            'license_key'             => $licenseKey,
            'grant_requests_nb'       => $licenseKey ? $licenseKey->countGrantRequests() : 0,
            'grant_requests_nb_dedup' => $licenseKey ? $licenseKey->countGrantRequests(deduplicateAppInstances: true) : 0,
            'grant_requests'          => $licenseKey ? $licenseKey->getGrantRequests() : [],
            'form'                    => $form,
        ], close: true);
    }

    $result = $form->processAndRedirectOnError();

    if (!$licenseKey) {
        $licenseKey = create_license_key(
            prefix: $result->get('prefix'),
            suffix: $result->get('suffix'),
        );
    }

    $licenseKey
        ->setTarget($result->get('target'))
        ->setUsageLimit($result->get('usage_limit'))
        ->setExpiresAt($result->get('expires_at'))
        ->save();

    redirect('/license-keys/' . $licenseKey->getLicenseKey());
});

route('/license-keys/<licenseKey>/simulate-grant', function(string $licenseKey): void
{
    assert_static_user_logged_in(':login');

    if (!($licenseKey = get_license_key($licenseKey))) throw new Microbe_NotFound_Exception("License Key not found");

    call_api(
        url:    '/license/verify',
        method: 'post',
        data:   [
            'app_id' => '00000000-0000-0000-0000-000000000000',
            'key'    => $licenseKey->getLicenseKey()
        ],
    );

    redirect('/license-keys/' . $licenseKey->getLicenseKey());
});

route('/license-keys/<licenseKey>/reset', function(string $licenseKey): void
{
    assert_static_user_logged_in(':login');

    if (!($licenseKey = get_license_key($licenseKey))) throw new Microbe_NotFound_Exception("License Key not found");
    $licenseKey->deleteGrantRequests();
    redirect('/license-keys/' . $licenseKey->getLicenseKey());
});

route('/license-keys/<licenseKey>/delete', function(string $licenseKey): void
{
    assert_static_user_logged_in(':login');

    if (!($licenseKey = get_license_key($licenseKey))) throw new Microbe_NotFound_Exception("License Key not found");
    $licenseKey->delete();
    redirect('/license-keys');
});

route('/feedbacks', function(): void
{
    assert_static_user_logged_in(':login');

    $pagination = pagination(
        totalItems:   count_feedbacks(),
        itemsPerPage: 50,
    );

    render('@console/feedbacks/default', [
        '_view'      => '/console/feedbacks/',
        'pagination' => $pagination,
        'feedbacks'  => get_feedbacks(
            offset: $pagination->getOffset(),
            limit:  $pagination->getItemsPerPage(),
        ),
    ]);
});

route('/maps', function(): void
{
    assert_static_user_logged_in(':login');
    die('not_implemented');
});

route('/app-instances', function(): void
{
    assert_static_user_logged_in(':login');

    $pagination = pagination(
        totalItems:   count_app_instances(),
        itemsPerPage: 50,
    );

    render('@console/app-instances/default', [
        '_view'         => '/console/app-instances/',
        'pagination'    => $pagination,
        'app_instances' => get_app_instances(
            withMapCount: true,
            offset:       $pagination->getOffset(),
            limit:        $pagination->getItemsPerPage(),
        ),
    ]);
});

route('/app-instances/<instanceUid>', function(string $instanceUid): void
{
    assert_static_user_logged_in(':login');
    if (!($appInstance = get_app_instance($instanceUid))) throw_404("Invalid app instance UID");

    if (is_post()) {
        $appInstance->setInternalNotes(get_nullable_str('internal_notes'))->save();
        redirect('./');
    }

    render('@console/app-instances/info', [
        '_view'        => '/console/app-instances/',
        'app_instance' => $appInstance,
        'maps'         => $appInstance->getMaps(),
    ]);
});

route('/shortener', function(): void
{
    assert_static_user_logged_in(':login');

    $pagination = pagination(
        totalItems:   count_short_urls(),
        itemsPerPage: 50,
    );

    render('@console/shortener/default', [
        '_view'      => '/console/shortener/',
        'pagination' => $pagination,
        'short_urls' => get_short_urls(
            offset: $pagination->getOffset(),
            limit:  $pagination->getItemsPerPage(),
        ),
    ]);
});

route('/shortener/new', function(): void
{
    assert_static_user_logged_in(':login');

    $url = get_nullable_str('url');
    $mode = get_nullable_str('mode');
    $manualSlug = get_nullable_str('manual_slug');

    if ($url) {
        if ($manualSlug) {
            $manualSlug = substr(preg_replace('/[^a-z0-9]/', '', strtolower($manualSlug)), 0, 64) ?: null;
        }

        $length = 'default';
        if ($mode === 'manual' && $manualSlug) {
            $length = null;
        } else if (preg_match('/^length_([a-z]+)$/', $mode, $m) && isset(ShortUrl::SLUG_LENGTHS[$m[1]])) {
            $length = $m[1];
            $manualSlug = null;
        } else {
            $manualSlug = null;
        }

        create_short_url(
            url:    $url,
            slug:   $manualSlug,
            length: $length,
        );
    }

    redirect('/shortener');
});

route('/shortener/<slug>', function(string $slug): void
{
    assert_static_user_logged_in(':login');
    if (!($shortUrl = get_short_url($slug))) throw_404("Invalid slug");

    $pagination = pagination(
        totalItems:   $shortUrl->countAccessLog(),
        itemsPerPage: 50,
    );

    render('@console/shortener/info', [
        '_view'                 => '/console/shortener/',
        'short_url'             => $shortUrl,
        'access_log_pagination' => $pagination,
        'access_log_items'      => $shortUrl->getAccessLog(
            offset: $pagination->getOffset(),
            limit:  $pagination->getItemsPerPage(),
        ),
    ]);
});

route('/shortener/<slug>/delete', function(string $slug): void
{
    assert_static_user_logged_in(':login');
    if ($shortUrl = get_short_url($slug)) $shortUrl->delete();
    redirect('/shortener');
});

route('/shortener/<slug>/clear-access-log', function(string $slug): void
{
    assert_static_user_logged_in(':login');
    if ($shortUrl = get_short_url($slug)) $shortUrl->clearAccessLog();
    redirect('/shortener/' . $shortUrl->getPublicSlug());
});

route('/shortener/<slug>/access-log/<accessLogId>/delete', function(string $slug, string $accessLogId): void
{
    assert_static_user_logged_in(':login');
    if (($shortUrl = get_short_url($slug)) && is_int_val($accessLogId)) {
        $shortUrl->deleteAccessLog((int) $accessLogId);
    }
    redirect('/shortener/' . $shortUrl->getPublicSlug());
});

route('/pages', function(): void
{
    assert_static_user_logged_in(':login');

    render('@console/pages/default', [
        '_view' => '/console/pages/',
        'pages' => get_static_content_names(),
    ]);
});

route('/pages/new', function(): void
{
    assert_static_user_logged_in(':login');

    if (!($name = get_nullable_str('name')) || !($lang = get_nullable_str('lang'))) throw_404("Invalid name or lang");
    redirect('/pages/' . $name . '/' . $lang);
});

route('/pages/<pageName>/delete', function(string $pageName): void
{
    assert_static_user_logged_in(':login');

    delete_static_content($pageName);
    redirect('/pages');
});

route('/pages/<pageName>/<lang>', function(string $pageName, string $lang): void
{
    assert_static_user_logged_in(':login');

    if (!preg_match('/^[a-z0-9_-]+$/', $pageName)) throw_404("Invalid page name format");

    $localeIsValid = false;
    foreach (get_app_locales() as $locale) {
        if ($locale->language->code2 === $lang) {
            $localeIsValid = true;
            break;
        }
    }

    if (!$localeIsValid) throw_404("Invalid locale");

    if (is_post()) {
        set_static_content_raw($pageName, $lang, get_nullable_str('raw') ?: '');
        redirect('./');
    }

    render('@console/pages/edit', [
        '_view'     => '/console/pages/',
        'page_name' => $pageName,
        'page_lang' => $lang,
        'page_raw'  => get_static_content_raw($pageName, $lang, fallback: null),
    ]);
});

clear_route_filters();
