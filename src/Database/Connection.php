<?php

declare(strict_types=1);

namespace App\Database;

use PDO;

final class Connection{
    /** @param array<string, string> $env */

    public static function new(array $env): PDO{
        $dsn = sprintf(
            "pgsql:host=%s;port=%s;dbname=%s",
            $env["DB_HOST"],
            $env["DB_PORT"],
            $env["DB_NAME"],
        );

        return new PDO($dsn, $env["DB_USER"],$env["DB_PASS"],[
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_EMULATE_PREPARES => false,
        ]);
    }
}