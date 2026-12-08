<?php

use App\Classes\Database;
use App\Controllers\PropertyController;
use App\DTO\PropertyDTO;
use App\Repositories\PropertyRepository;

require dirname(__DIR__) . '/vendor/autoload.php';
$dotenv = Dotenv\Dotenv::createImmutable(dirname(__DIR__));
$dotenv->load();

$db = new Database();
$repo = new PropertyRepository($db);
$controller = new PropertyController($repo);

require dirname(__DIR__) . '/routes/api.php';