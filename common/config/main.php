<?php

$db = [
    'host' => getenv('DALT_DB_HOST'),
    'username' => getenv('DALT_DB_USER'),
    'password' => getenv('DALT_DB_PASSWORD'),
    'dbname' => getenv('DALT_DB_NAME'),
];

if (in_array(false, $db, true) || in_array('', $db, true)) {
    throw new RuntimeException('Missing DALT_DB_* settings. See readme.md.');
}

return [
    'db' => [
        'development' => $db,
        'production' => $db,
    ],
];
