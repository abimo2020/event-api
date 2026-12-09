<?php

declare(strict_types=1);

namespace App\Config;

use RuntimeException;

final class Env {
    /** @return array <string, string> */
    public static function load(string $path): array {
        if(!file_exists($path)){
            throw new RuntimeException("Not found .env file");
        }

        $data = parse_ini_file($path,false,INI_SCANNER_RAW);
        if ($data === false) {
            throw new RuntimeException("The .env file cannot be read.");
        }
        return $data;
    }
}