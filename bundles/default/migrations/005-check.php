<?php declare(strict_types=1);

return db_table_exists('short_urls')
    && db_table_exists('short_urls_access');
