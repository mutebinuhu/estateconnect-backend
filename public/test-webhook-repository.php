<?php

use App\Classes\Database;
use App\Repositories\WebHookRepository;
use Dotenv\Dotenv;

require dirname(__DIR__) . '/vendor/autoload.php';

try {
    //Dotenv::createImmutable(__DIR__)->load();
    Dotenv::createImmutable(dirname(__DIR__))->load();

$database = new Database();
$repo = new WebHookRepository($database);
$existsBefore = $repo->exits('evt-10025');
$saved = false;
if(!$existsBefore)
    {
        $saved = $repo->save('evt-10025', 'new_lead');
    }
$existsAfter = $repo->exits('evt-10025');
echo json_encode([
        'exists_before' => $existsBefore,
        'saved' => $saved,
        'exists_after' => $existsAfter
    ], JSON_PRETTY_PRINT);
} catch (\Throwable $e) {
    http_response_code(500);

    echo json_encode([
        'success' => false,
        'message' => $e->getMessage()
    ]);
}