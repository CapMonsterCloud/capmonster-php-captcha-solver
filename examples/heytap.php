<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\HeyTapCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

$request = new HeyTapCustomTaskRequest(
    'https://yourwebsite.com/page-with-heytap',
    'your-website-key',
    apiServer: 'captcha-sec.heytapmobi.com',
    userAgent: 'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
