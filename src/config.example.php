<?php

/**
 * Copy this file to src/config.php and set your database details.
 * (Environment variables with the same names in capitals, e.g. DB_HOST,
 * override these values.)
 */

return [
    'db_driver' => 'mysql',          // 'mysql' (primary) or 'sqlite' (demo)
    'db_host'   => '127.0.0.1',
    'db_port'   => '3306',
    'db_name'   => 'contact_manager',
    'db_user'   => 'root',
    'db_pass'   => '',
    // 'db_sqlite_path' => __DIR__ . '/../database.sqlite',
];
