<?php

declare(strict_types=1);

require __DIR__ . "/../vendor/autoload.php";

use App\Config\Env;
use App\Database\Connection;

$env = Env::load(__DIR__ . "/../.env");
$pdo = Connection::new($env);

// --fresh: hapus semua tabel dulu
if(in_array("--fresh",$argv,true)){
    foreach(["orders","events","api_tokens","users"] as $table) {
        $pdo->exec("DROP TABLE IF EXISTS $table CASCADE");
        echo "Tabel $table telah dihapus" . PHP_EOL;
    }
}

$pdo->exec(file_get_contents(__DIR__ . "/../database/schema.sql"));
echo "Migrasi telah selesai." . PHP_EOL;

$table = $pdo->query(
    "SELECT table_name FROM information_schema.tables WHERE table_schema = 'public' ORDER BY table_name"
)->fetchAll(PDO::FETCH_COLUMN);

echo "Tabel: " . implode(",",$table) . PHP_EOL;