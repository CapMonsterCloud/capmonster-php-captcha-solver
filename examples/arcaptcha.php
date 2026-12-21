<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\ArCaptchaRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

$request = new ArCaptchaRequest(
    'https://yourwebsite.com/page-with-arcaptcha',
    'your-website-key',
    isInvisible: false,
    userAgent: 'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
