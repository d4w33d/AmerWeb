<?php declare(strict_types=1);

class LicenseKey extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'license_keys';
    public const FIELD_ID    = 'license_key';
    public const AUTO_ID     = false;

    protected array $fields = [

        [ 'name' => 'license_key', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'created_at',  'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'target',      'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'usage_limit', 'type' => Microbe_Entity::T_INT      ],
        [ 'name' => 'expires_at',  'type' => Microbe_Entity::T_DATETIME ],

    ];

    // ---{ Class Methods }-----------------------------------------------------

    public static function generate(
        ?string $prefix    = null,
        ?string $suffix    = null,
        int     $columns   = 8,
        string  $separator = '-',
    ): string
    {
        if ($prefix) $columns--;
        if ($suffix) $columns--;

        $parts = [];
        if ($prefix) $parts[] = $prefix;
        for ($i = 0; $i < $columns; $i++) $parts[] = password(len: 4, useSpecials: false, changeCase: false);
        if ($suffix) $parts[] = $suffix;

        return implode($separator, $parts);
    }

    // ---{ Entity Methods }----------------------------------------------------

    public function getLicenseKeyShortified(): string
    {
        $k = $this->getLicenseKey() ?: '';
        return substr($k, 0, 10) . '...' . substr($k, -10);
    }

    public function setAutoLicenseKey(
        ?string $prefix    = null,
        ?string $suffix    = null,
        int     $columns   = 8,
        string  $separator = '-',
    ): LicenseKey
    {
        return $this->setLicenseKey(static::generate(
            prefix:    $prefix,
            suffix:    $suffix,
            columns:   $columns,
            separator: $separator,
        ));
    }

    public function isOverUsageLimit(): bool
    {
        if (!($limit = $this->getUsageLimit())) return false;
        return $this->countGrantRequests() >= $limit;
    }

    public function isExpired(): bool
    {
        if (!($expires = $this->getExpiresAt(true))) return false;
         return $expires < new DateTime();
    }

    public function getGrantRequests(?string $resultCode = null): array
    {
        return get_grant_requests(licenseKey: $this->getLicenseKey(), resultCode: $resultCode);
    }

    public function countGrantRequests(?string $resultCode = null, bool $deduplicateAppInstances = false): int
    {
        return count_grant_requests(
            licenseKey: $this->getLicenseKey(),
            resultCode: $resultCode,
            deduplicateAppInstances: $deduplicateAppInstances
        );
    }

    public function getCountedGrantRequests(): ?int
    {
        return ($nb = $this->getExtraData('nb_grant_requests')) !== null ? (int) $nb : null;
    }

    public function getLastGrantRequest(): ?GrantRequest
    {
        return get_grant_requests(licenseKey: $this->getLicenseKey(), resultCode: $resultCode, limit: 1)[0] ?? null;
    }

    public function deleteGrantRequests(): static
    {
        delete_grant_requests($this->getLicenseKey());
        return $this;
    }

}
