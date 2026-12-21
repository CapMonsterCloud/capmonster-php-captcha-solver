<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\FengkongCloudCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

$request = new FengkongCloudCustomTaskRequest(
    'https://yourwebsite.com/page-with-fengkongcloud',
    'your-website-key',
    apiJsUrl: 'https://castatic.fengkongcloud.com/pr/vX.X.X/smcp.min.js',
    userAgent: 'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
