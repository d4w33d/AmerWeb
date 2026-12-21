<?php declare(strict_types=1);

return db_table_exists('license_keys')
    && db_table_exists('grant_requests')
    && db_table_exists('pings');
