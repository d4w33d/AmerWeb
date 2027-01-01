<?php declare(strict_types=1);

// ---{ License keys }---

api_route(
    path: 'license/verify',
    method: 'POST',
    skipAppCheck: true,
    callback: function(?AppInstance $appInstance, array $postedData): void
    {
        if (!is_string($localUuid = ($postedData['app_id'] ?? null)) || !($localUuid = trim($localUuid))) $localUuid = null;

        if (!is_string($licenseKey = ($postedData['key']    ?? null))) $licenseKey = '';
        $licenseKey = strtolower(preg_replace('/\s/', '', $licenseKey)) ?: null;

        $err = GrantRequest::RESULT_CODE_SUCCESS;

        if (!$localUuid) {
            $err = GrantRequest::RESULT_CODE_MISSING_APP;
        } else if (!($appInstance = get_app_instance_by_uuid($localUuid))) {
            $err = GrantRequest::RESULT_CODE_INVALID_APP;
        } else if (!$licenseKey) {
            $err = GrantRequest::RESULT_CODE_MISSING_KEY;
        } else if (!($licenseKeyInstance = get_license_key($licenseKey))) {
            $err = GrantRequest::RESULT_CODE_INVALID_KEY;
        } else if ($licenseKeyInstance->isExpired()) {
            $err = GrantRequest::RESULT_CODE_EXPIRED_KEY;
        } else if ($licenseKeyInstance->isOverUsageLimit()) {
            $err = GrantRequest::RESULT_CODE_LIMIT_REACHED;
        }

        add_grant_request(
            localUuid:  $localUuid,
            licenseKey: $licenseKey,
            resultCode: $err,
        );

        if ($err !== GrantRequest::RESULT_CODE_SUCCESS) api_error($err);
        api_success();
    }
);

// ---{ Ping }---

api_route(
    path: 'ping',
    method: 'POST',
    skipAppCheck: true,
    callback: function(?AppInstance $appInstance, array $postedData): void
    {
        if (!is_string($localUuid = ($postedData['app_id'] ?? null)) || !($localUuid = trim($localUuid))) $localUuid = null;
        if (!is_string($eventName = ($postedData['event_name'] ?? null)) || !($eventName = trim($eventName))) $eventName = null;
        if (!is_string($extraData = ($postedData['extra_data'] ?? null)) || !($extraData = trim($extraData))) $extraData = null;

        if (!$appName) api_error('missing_app');
        if (!$eventName) api_error('missing_event');
        if (!preg_match('/^[a-z0-9_]{1,64}$/', $eventName)) api_error('invalid_event_format');

        add_ping(
            localUuid: $localUuid,
            eventName: $eventName,
            extraData: $extraData,
        );

        api_success();
    }
);

// ---{ App registration / auth }---

api_route(
    path: 'apps/register',
    method: 'POST',
    skipAppCheck: true,
    callback: function(?AppInstance $appInstance, array $postedData): void
    {
        if (!($uuid = get_app_instance_uuid_from_api_request())) json_error('missing_app_id', "Missing App ID");
        if (!is_uuid($uuid)) json_error('invalid_app_id_format', "Invalid App ID Format");

        $appInstance = get_or_create_app_instance($uuid, ping: true);

        api_success([ 'secret_token' => $appInstance->getSecretToken() ]);
    }
);

api_route(
    path: 'apps/auth',
    method: 'POST',
    assertApp: true,
    assertAppOwner: true,
    callback: function(AppInstance $appInstance, array $postedData): void
    {
        if (isset($postedData['maps']) && is_array($postedData['maps'])) {
            foreach ($postedData['maps'] as $mapInfo) {
                if (!is_uuid($uuid = ($mapInfo['id'] ?? null))) continue;
                $isPublic = ($mapInfo['isPublic'] ?? false) === true;
                sync_map_public_mode($appInstance, $uuid, $isPublic);
            }
        }

        api_success();
    }
);

// ---{ Maps }---

api_route(
    path: 'maps',
    method: 'POST',
    assertApp: true,
    assertAppOwner: true,
    callback: function(AppInstance $appInstance, array $postedData): void
    {
        if (!is_uuid($uuid = ($postedData['id'] ?? null))) api_error('invalid_map_id');
        if (!($map = sync_map_data($appInstance, $uuid, $postedData))) api_error('unable_to_create_map');

        api_success([
            'public_url' => $map->getPublicUrl(),
            'stats' => [ 'nb_visits' => 0, 'nb_added' => 0 ],
        ]);
    }
);

api_route(
    path: 'maps/<mapSlug>',
    method: 'GET',
    callback: function(?AppInstance $appInstance, array $postedData, string $mapSlug): void
    {
        $map = get_map_by_slug($mapSlug) ?: api_error('invalid_map_reference');
        if (!$map->isPublic()) throw_404('map_is_private');

        api_success($map->toPublic(target: 'api'));
    }
);

// ---{ Feedback }---

api_route(
    path: 'feedback',
    method: 'POST',
    skipAppCheck: true,
    callback: function(?AppInstance $appInstance, array $postedData): void
    {
        if (!is_string($appUuid = ($postedData['app_id']  ?? null)) || !($appUuid = trim($appUuid))) $appUuid = null;
        if (!is_string($topic   = ($postedData['topic']   ?? null)) || !($topic   = trim($topic)))   $topic   = null;
        if (!is_string($text    = ($postedData['text']    ?? null)) || !($text    = trim($text)))    $text    = null;
        if (!is_string($contact = ($postedData['contact'] ?? null)) || !($contact = trim($contact))) $contact = null;

        if (!$topic && !$text && !$contact) {
            api_error('invalid_data');
        }

        $appInstance = $appUuid ? get_app_instance_by_uuid($appUuid) : null;

        (new Feedback())
            ->setIdUser(null)
            ->setIdAppInstance($appInstance?->getId())
            ->setTopic($topic)
            ->setDescription($text)
            ->setContact($contact)
            ->save();

        api_success();
    }
);

// ---{ Root / Unhandled }---

api_route(path: '/', callback: function(): void { json_success([ 'version' => 1 ]); });
api_route(path: '/<anything*>', callback: function(): void { json_error('not_found', code: 404); });
api_route(path: '/', version: null, callback: function(): void { redirect('https://amernav.com'); });
