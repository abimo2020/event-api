<?php

declare(strict_types=1);

require __DIR__ . "/../vendor/autoload.php";

use App\Config\Env;
use App\Database\Connection;

header("Content-Type: application/json; charset=utf-8");  

function response(array $data, int $status = 200) : never {
    http_response_code($status);
    echo json_encode($data, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
    exit;
}

try {
    $env = Env::load(__DIR__ . "/../.env");
    $pdo = Connection::new($env);

    $method = $_SERVER["REQUEST_METHOD"];
    $path = parse_url($_SERVER["REQUEST_URI"],PHP_URL_PATH);
    
    if($method === "GET" && $path === "/health") {
        $version = $pdo->query("SHOW server_version")->fetchColumn();
        response(["status"=>"ok", "database" => "connected", "postgresql"=>$version]);
    }

    response(["error"=> "Not found endpoint"],404);
}catch(Throwable $e){
    error_log($e::class . ": " . $e->getMessage());

    $debug = ($env["APP_DEBUG"]??"false") === "true";
    response(
        ["error"=> "Internal server error."] + ($debug? ["detail"=>$e->getMessage()]:[]),
    );
}


