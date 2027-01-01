<?php declare(strict_types=1);

class AppInstance extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'app_instances';

    protected array $fields = [
        [ 'name' => 'id',                 'type' => Microbe_Entity::T_INT      ],
        [ 'name' => 'uid',                'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'created_at',         'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'updated_at',         'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'id_user',            'type' => Microbe_Entity::T_INT      ],
        [ 'name' => 'ping_at',            'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'local_uuid',         'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'secret_token',       'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'initial_ip_address', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'last_ip_address',    'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'internal_notes',     'type' => Microbe_Entity::T_STRING   ],
    ];

    // ---{ Entity Methods }----------------------------------------------------

    public function generateSecretToken(): static
    {
        return $this->setSecretToken(password(len: 128, useSpecials: false));
    }

    public function getMaps(int $offset = 0, ?int $limit = null): array
    {
        return get_maps(appInstance: $this, offset: $offset, limit: $limit);
    }

    public function countMaps(): int
    {
        return count_maps(appInstance: $this);
    }

    public function getCountedPublicMaps(): ?int
    {
        return ($v = $this->getExtraData('nb_public_maps')) !== null ? (int) $v : null;
    }

    public function getCountedPrivateMaps(): ?int
    {
        return ($v = $this->getExtraData('nb_private_maps')) !== null ? (int) $v : null;
    }

}
