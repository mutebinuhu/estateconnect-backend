
<?php

require dirname(__DIR__) . '/vendor/autoload.php';

use Dotenv\Dotenv;
use App\Classes\Database;
use App\Repositories\LeadRepository;

// Load environment variables
$root = dirname(__DIR__);
Dotenv::createImmutable($root)->load();

$database = new Database();
$repository = new LeadRepository($database);
$leadInfo = [
    'lead_id' => 'TEST-LEAD-003',
    'customer_name' => 'Sarah Johnson',
    'phone' => '+256700123456',
    'email' => 'sarah@example.com',
    'message' => 'I am interested in a two-bedroom apartment.'
];
$createLead = $repository->createLead($leadInfo);
if($createLead)
    {
       echo  "Lead Created";
        exit();
    }

echo "Lead Not Created";