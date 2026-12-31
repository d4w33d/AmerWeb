<?php declare(strict_types=1);

class ShortUrl extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'short_urls';
    public const FIELD_ID    = 'public_slug';
    public const AUTO_ID     = false;

    public const SLUG_LENGTHS = [
        'default' => 7,
        'tiny'    => 3,
        'short'   => 5,
        'long'    => 11,
    ];

    protected array $fields = [
        [ 'name' => 'public_slug', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'created_at',  'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'url',         'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'expires_at',  'type' => Microbe_Entity::T_DATETIME ],
    ];

    // ---{ Class Methods }-----------------------------------------------------

    public static function generate(
        string              $url,
        ?string             $slug     = null,
        int | string | null $length   = 'default',
        int                 $maxTries = 100,
    ): static
    {
        if ($slug === null) {
            if (!$length) $length = 'default';
            if (is_string($length)) $length = static::SLUG_LENGTHS[$length] ?? static::SLUG_LENGTHS['default'];
            $tries = 0;
            while ($slug === null || get_short_url($slug)) {
                if ($tries > $maxTries) {
                    if (++$length > 64) throw new Microbe_Exception("Reached maximum slug length");
                }
                $slug = password(len: $length, useSpecials: false, changeCase: false);
            }
        }

        return (new static())
            ->setPublicSlug($slug)
            ->setUrl($url)
            ->save(method: 'insert');
    }

    // ---{ Entity Methods }----------------------------------------------------

    public function isExpired(): bool
    {
        if (!($expires = $this->getExpiresAt(true))) return false;
         return $expires < new DateTime();
    }

    public function getShortUrl(): string
    {
        return get_public_url('/s/' . $this->getPublicSlug());
    }

    public function addAccessLog(?string $trackingCode = null): int
    {
        return add_short_url_access($shortUrl, $trackingCode);
    }

    public function getAccessLog(int $offset = 0, ?int $limit = null): array
    {
        return get_short_url_access_log(
            shortUrl: $this,
            offset:   $offset,
            limit:    $limit,
        );
    }

    public function countAccessLog(): int
    {
        return count_short_url_access_log($this);
    }

    public function clearAccessLog(): static
    {
        clear_short_url_access_log($this);
        return $this;
    }

    public function deleteAccessLog(int $id): static
    {
        delete_short_url_access_log($id, $this);
        return $this;
    }

}
