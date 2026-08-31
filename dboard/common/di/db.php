<?php

declare(strict_types=1);

/**
 * db.php
 *
 * PHP Version 8.4
 *
 * @copyright 2010-2026 Blackcube - Philippe Gaultier
 * @license https://www.blackcube.io/license
 * @link https://www.blackcube.io
 */

use Yiisoft\Db\Cache\SchemaCache;
use Yiisoft\Db\Connection\ConnectionInterface;
use Yiisoft\Db\Mysql\Connection;
use Yiisoft\Db\Mysql\Driver;
use Yiisoft\Definitions\Reference;

$dsn = sprintf('mysql:host=%s;dbname=%s;port=%d',
    getenv('DB_HOST') ?: 'localhost',
    getenv('DB_DATABASE') ?: '',
    (int) (getenv('DB_PORT') ?: 3306),
);

return [
    Driver::class => [
        'class' => Driver::class,
        '__construct()' => [
            $dsn,
            getenv('DB_USER') ?: '',
            getenv('DB_PASSWORD') ?: '',
        ],
        'charset()' => ['UTF8MB4'],
    ],
    ConnectionInterface::class => [
        'class' => Connection::class,
        '__construct()' => [
            'driver' => Reference::to(Driver::class),
            'schemaCache' => Reference::to(SchemaCache::class),
        ],
    ],
];
