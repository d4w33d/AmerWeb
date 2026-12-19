<?php declare(strict_types=1);

class Feedback extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'feedbacks';

    protected array $fields = [
        [ 'name' => 'id',              'type' => Microbe_Entity::T_INT                         ],
        [ 'name' => 'uid',             'type' => Microbe_Entity::T_STRING                      ],
        [ 'name' => 'created_at',      'type' => Microbe_Entity::T_DATETIME                    ],
        [ 'name' => 'updated_at',      'type' => Microbe_Entity::T_DATETIME                    ],
        [ 'name' => 'id_user',         'type' => Microbe_Entity::T_INT                         ],
        [ 'name' => 'id_app_instance', 'type' => Microbe_Entity::T_INT                         ],
        [ 'name' => 'topic',           'type' => Microbe_Entity::T_STRING                      ],
        [ 'name' => 'description',     'type' => Microbe_Entity::T_STRING                      ],
        [ 'name' => 'contact',         'type' => Microbe_Entity::T_STRING                      ],
        [ 'name' => 'is_read',         'type' => Microbe_Entity::T_BOOL,    'default' => false ],
        [ 'name' => 'is_answered',     'type' => Microbe_Entity::T_BOOL,    'default' => false ],
    ];

    // ---{ Entity Methods }----------------------------------------------------

}
