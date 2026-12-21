<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
// Import ProxyInfo and ProxyType if you plan to use your own proxy
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\AltchaCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Basic example without a proxy
// CapMonster Cloud uses its own proxies automatically
$request = new AltchaCustomTaskRequest(
    'https://yourwebsite.com/page-with-altcha',
    '',
    'your-challenge',
    'your-iterations',
    'your-salt',
    'your-signature',
    userAgent: 'userAgentPlaceholder',
);

// Example with your own proxy
// Uncomment this block if you want to use your own proxy
/*
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = new AltchaCustomTaskRequest(
    'https://yourwebsite.com/page-with-altcha',
    '',
    'your-challenge',
    'your-iterations',
    'your-salt',
    'your-signature',
    proxy: $proxy,
    userAgent: 'userAgentPlaceholder',
);
*/

$solution = $client->solve($request);
print_r($solution);
