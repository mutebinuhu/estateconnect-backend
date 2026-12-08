<?php

require_once __DIR__ . '/vendor/autoload.php';

use App\Services\LeadService;
use App\Repositories\LeadRepositoryInterface;

var_dump(class_exists(LeadService::class));
var_dump(interface_exists(LeadRepositoryInterface::class));