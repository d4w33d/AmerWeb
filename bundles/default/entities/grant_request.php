<?php declare(strict_types=1);

class GrantRequest extends Microbe_Entity
{

    // ---{ Definition }--------------------------------------------------------

    public const RESULT_CODE_SUCCESS       = 'success';
    public const RESULT_CODE_MISSING_APP   = 'missing_app';
    public const RESULT_CODE_INVALID_APP   = 'invalid_app';
    public const RESULT_CODE_MISSING_KEY   = 'missing_key';
    public const RESULT_CODE_INVALID_KEY   = 'invalid_key';
    public const RESULT_CODE_EXPIRED_KEY   = 'expired_key';
    public const RESULT_CODE_REVOKED_KEY   = 'revoked_key';
    public const RESULT_CODE_LIMIT_REACHED = 'limit_reached';

    public const CRUD_METHOD = 'db';
    public const TABLE_NAME  = 'grant_requests';

    protected array $fields = [
        [ 'name' => 'id',          'type' => Microbe_Entity::T_INT      ],
        [ 'name' => 'created_at',  'type' => Microbe_Entity::T_DATETIME ],
        [ 'name' => 'ip_address',  'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'local_uuid',  'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'license_key', 'type' => Microbe_Entity::T_STRING   ],
        [ 'name' => 'result_code', 'type' => Microbe_Entity::T_STRING   ],
    ];

    // ---{ Entity Methods }----------------------------------------------------

}
