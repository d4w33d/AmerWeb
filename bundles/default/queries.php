<?php declare(strict_types=1);

// ---{ License keys and grand requests }---

function create_license_key(
    ?string $prefix    = null,
    ?string $suffix    = null,
    int     $columns   = 8,
    string  $separator = '-',
): ?LicenseKey
{
    return (new LicenseKey())
        ->setAutoLicenseKey(
            prefix:    $prefix,
            suffix:    $suffix,
            columns:   $columns,
            separator: $separator,
        )
        ->save(method: 'insert');
}

function get_license_keys(): array
{
    return LicenseKey::fetchAll(function(Microbe_Query_Builder $qb): void
    {
        $qb
            ->select('(SELECT COUNT(*) FROM grant_requests AS gr WHERE gr.license_key = _t.license_key) AS nb_grant_requests')
            ->clearOrder()
            ->order('created_at', 'DESC')
            ->order('expires_at', 'DESC')
            ->order('license_key', 'ASC');
    });
}

function get_license_key(string $licenseKey): ?LicenseKey { return LicenseKey::fetchOneByLicenseKey($licenseKey); }

function add_grant_request(
    ?string $localUuid = null,
    ?string $licenseKey = null,
    ?string $resultCode = null,
): GrantRequest
{
    return (new GrantRequest())
        ->setIpAddress(get_remote_ip())
        ->setLocalUuid($localUuid)
        ->setLicenseKey($licenseKey)
        ->setResultCode($resultCode)
        ->save();
}

function get_grant_requests(
    ?string $licenseKey        = null,
    ?bool   $invalidLicenseKey = null,
    ?string $resultCode        = null,
    int     $offset            = 0,
    ?int    $limit             = null,
): array
{
    return GrantRequest::fetchAll(function(Microbe_Query_Builder $qb) use ($licenseKey, $invalidLicenseKey, $resultCode, $offset, $limit): void
    {
        $qb->clearSelect()->select('_t.*');

        if ($licenseKey) $qb->where($qb->isEqual('_t.license_key', $licenseKey));
        if ($resultCode) $qb->where($qb->isEqual('_t.result_code', $resultCode));
        if ($limit) $qb->offset($offset)->limit($limit);

        if ($invalidLicenseKey === true) {
            $qb
                ->leftJoin('license_keys', 'lk', 'lk.license_key = _t.license_key')
                ->where($qb->isNull('lk.license_key'));
        }

        $qb
            ->clearOrder()
            ->order('_t.created_at', 'DESC')
            ->order('_t.id', 'DESC');
    });
}

function count_grant_requests(
    ?string $licenseKey              = null,
    ?string $resultCode              = null,
    bool    $deduplicateAppInstances = false,
): int
{
    $qb = GrantRequest::query();

    if ($licenseKey) $qb->where($qb->isEqual('license_key', $licenseKey));
    if ($resultCode) $qb->where($qb->isEqual('result_code', $resultCode));

    if ($deduplicateAppInstances) $qb->select('COUNT(DISTINCT local_uuid)');
    else $qb->select('COUNT(*)');

    return (int) $qb->value();
}

function delete_grant_requests(string $licenseKey): void
{
    ($qb = GrantRequest::query())
        ->where($qb->isEqual('license_key', $licenseKey))
        ->delete();
}

// ---{ Pings }---

function add_ping(
    ?string $localUuid = null,
    ?string $eventName = null,
    ?string $extraData = null,
): Ping
{
    return (new Ping())
        ->setIpAddress(get_remote_ip())
        ->setLocalUuid($localUuid)
        ->setEventName($eventName)
        ->setEventData($extraData)
        ->save();
}

// ---{ App Instance }---

function get_app_instance(object | int | string $appInstance): ?AppInstance { return AppInstance::fetchOneMixed($appInstance); }
function get_app_instance_by_uuid(string $uuid): ?AppInstance { return AppInstance::fetchOneByLocalUuid($uuid); }

function get_app_instances(
    bool $withMapCount = false,
    int  $offset       = 0,
    ?int $limit        = null
): array
{
    return AppInstance::fetchAll(function(Microbe_Query_Builder $qb) use ($withMapCount, $offset, $limit): void
    {
        if ($withMapCount) {
            $qb->select('(SELECT COUNT(*) FROM maps AS mp WHERE mp.id_app_instance = _t.id AND mp.is_public) AS nb_public_maps');
            $qb->select('(SELECT COUNT(*) FROM maps AS mp WHERE mp.id_app_instance = _t.id AND NOT mp.is_public) AS nb_private_maps');
        }

        if ($limit) $qb->offset($offset)->limit($limit);
        $qb
            ->clearOrder()
            ->order('ping_at', 'DESC')
            ->order('created_at', 'DESC')
            ->order('id', 'DESC');
    });
}

function count_app_instances(): int { return AppInstance::countAll(); }

// ---{ Maps }---

function get_map(object | int | string $map): ?Map { return Map::fetchOneMixed($map); }
function get_map_by_slug(string $slug): ?Map { return Map::fetchOneByPublicSlug($slug); }

function get_map_by_app_instance_and_uuid(AppInstance $appInstance, string $uuid): ?Map
{
    return Map::fetchOne(function(Microbe_Query_Builder $qb) use ($appInstance, $uuid): void
    {
        $qb->where($qb->andX([
            $qb->isEqual('id_app_instance', $appInstance->getId()),
            $qb->isEqual('local_uuid', $uuid),
        ]));
    });
}

function get_maps(
    ?AppInstance $appInstance  = null,
    int          $offset       = 0,
    ?int         $limit        = null,
    bool         $countOnly    = false,
): array | int
{
    $modifier = function(Microbe_Query_Builder $qb) use ($appInstance, $offset, $limit): void
    {
        if ($appInstance) $qb->where($qb->isEqual('id_app_instance', $appInstance->getId()));
        if ($limit) $qb->offset($offset)->limit($limit);
        $qb
            ->clearOrder()
            ->order('updated_at', 'DESC')
            ->order('created_at', 'DESC')
            ->order('id', 'DESC');
    };

    return $countOnly ? Map::countAll($modifier) : Map::fetchAll($modifier);
}

function count_maps(?AppInstance $appInstance = null): int
{
    return get_maps(
        appInstance: $appInstance,
        countOnly: true,
    );
}

function get_map_elements(Map $map): array
{
    return ($qb = db('maps_elements'))
        ->select('*')
        ->where($qb->isEqual('id_map', $map->getId()))
        ->order('position', 'ASC')
        ->limit(999)
        ->all();
}

function clear_map_elements(Map $map): void
{
    ($qb = db('maps_elements'))
        ->where($qb->isEqual('id_map', $map->getId()))
        ->delete();
}

function get_next_map_element_position(Map $map): int
{
    $position = ($qb = db('maps_elements'))
        ->select('position')
        ->where($qb->isEqual('id_map', $map->getId()))
        ->order('position', 'DESC')
        ->limit(1)
        ->value();

    return $position === null ? 0 : (((int) $position) + 1);
}

function add_map_element(
    Map               $map,
    string            $localUuid,
    string            $type,
    ?string           $name,
    DateTimeInterface $createdTime,
    array             $data,
): void
{
    db('maps_elements')->insert([
        'id_map'       => $map->getId(),
        'position'     => get_next_map_element_position($map),
        'local_uuid'   => $localUuid,
        'type'         => $type,
        'name'         => $name,
        'created_time' => $createdTime->format('Y-m-d H:i:s.v'),
        'data'         => json_encode($data),
    ]);
}

// ---{ Feedbacks }---

function get_feedbacks(
    ?AppInstance $appInstance = null,
    ?User        $user        = null,
    ?bool        $isRead      = null,
    ?bool        $isAnswered  = null,
    int          $offset      = 0,
    ?int         $limit       = null,
    bool         $countOnly   = false,
): array | int
{
    $modifier = function(Microbe_Query_Builder $qb) use ($appInstance, $user, $isRead, $isAnswered, $offset, $limit): void
    {
        if ($appInstance) $qb->where($qb->isEqual('id_app_instance', $appInstance->getId()));
        if ($user) $qb->where($qb->isEqual('id_user', $user->getId()));
        if ($isRead !== null) $qb->where($qb->isTrueOrFalse('is_read', $isRead));
        if ($isAnswered !== null) $qb->where($qb->isTrueOrFalse('is_answered', $isAnswered));
        if ($limit) $qb->offset($offset)->limit($limit);
        $qb
            ->clearOrder()
            ->order('updated_at', 'DESC')
            ->order('created_at', 'DESC')
            ->order('id', 'DESC');
    };

    return $countOnly ? Feedback::countAll($modifier) : Feedback::fetchAll($modifier);
}

function count_feedbacks(
    ?AppInstance $appInstance = null,
    ?User        $user        = null,
    ?bool        $isRead      = null,
    ?bool        $isAnswered  = null,
): int
{
    return get_feedbacks(
        appInstance: $appInstance,
        user:        $user,
        isRead:      $isRead,
        isAnswered:  $isAnswered,
        countOnly:   true,
    );
}

// ---{ URL Shortener }---

function get_short_url(string $slug): ?ShortUrl { return ShortUrl::fetchOneByPublicSlug($slug); }

function get_short_urls_by_url(string $url, int $limit = null): array
{
    return ShortUrl::fetchAll(function(Microbe_Query_Builder $qb) use ($url, $limit): void
    {
        $qb
            ->isEqual('url', $url)
            ->limit($limit)
            ->clearOrder()
            ->order('created_at', 'DESC')
            ->order('public_slug', 'DESC');
    });
}

function get_last_short_urls_by_url(string $url): ?ShortUrl
{
    return get_short_urls_by_url($url, limit: 1)[0] ?? null;
}

function get_short_urls(
    ?string $q = null,
    int     $offset    = 0,
    ?int    $limit     = null,
    bool    $countOnly = false,
): array | int
{
    $modifier = function(Microbe_Query_Builder $qb) use ($q, $offset, $limit): void
    {
        $qb->select('(SELECT COUNT(*) FROM short_urls_access AS sua WHERE sua.public_slug = _t.public_slug) AS nb_access');

        if ($q) {
            $qb->where($qb->orX([
                $qb->isLike('public_slug', '%' . $q . '%'),
                $qb->isLike('url', '%' . $q . '%'),
            ]));
        }

        if ($limit) $qb->offset($offset)->limit($limit);

        $qb
            ->clearOrder()
            ->order('created_at', 'DESC')
            ->order('public_slug', 'DESC');
    };

    return $countOnly ? ShortUrl::countAll($modifier) : ShortUrl::fetchAll($modifier);
}

function count_short_urls(?string $q = null): int
{
    return get_short_urls(q: $q, countOnly: true);
}

function get_short_url_access_log(
    ShortUrl $shortUrl,
    int      $offset    = 0,
    ?int     $limit     = null,
    bool     $countOnly = false,
): array | int
{
    ($qb = db('short_urls_access', 'sua'))
        ->where($qb->isEqual('public_slug', $shortUrl->getPublicSlug()))
        ->order('created_at', 'DESC')
        ->order('id', 'DESC');

    if ($limit) $qb->offset($offset)->limit($limit);

    return $countOnly
        ? (int) $qb->select('COUNT(*)')->value()
        : $qb->select([
            'sua.id',
            'sua.created_at',
            'sua.ip_address',
            'sua.user_agent',
            'sua.tracking_code',
        ])->all();
}

function count_short_url_access_log(ShortUrl $shortUrl): int
{
    return get_short_url_access_log(
        shortUrl:  $shortUrl,
        countOnly: true,
    );
}

function add_short_url_access(ShortUrl $shortUrl, ?string $trackingCode = null): int
{
    return db('short_urls_access')->insert([
        'public_slug'   => $shortUrl->getPublicSlug(),
        'created_at'    => db_now(),
        'ip_address'    => get_remote_ip(),
        'user_agent'    => get_user_agent(),
        'tracking_code' => $trackingCode,
    ]);
}

function clear_short_url_access_log(ShortUrl $shortUrl): void
{
    ($qb = db('short_urls_access'))
        ->where($qb->isEqual('public_slug', $shortUrl->getPublicSlug()))
        ->delete();
}

function delete_short_url_access_log(int $id, ?ShortUrl $shortUrl = null): void
{
    ($qb = db('short_urls_access'))
        ->where($qb->isEqual('id', $id));
    if ($shortUrl) $qb->where($qb->isEqual('public_slug', $shortUrl->getPublicSlug()));
    $qb->delete();
}
