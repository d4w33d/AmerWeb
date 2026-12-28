<?php declare(strict_types=1);

class Ping extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'pings';

    protected array $fields = [
        [ 'name' => 'id',         'type' => Microbe_Entity::T_INT      ],
        [ 'name' => 'created_at', 'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'ip_address', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'local_uuid', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'event_name', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'event_data', 'type' => Microbe_Entity::T_STRING   ],
    ];

    // ---{ Entity Methods }----------------------------------------------------

}
