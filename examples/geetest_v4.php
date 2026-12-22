<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
// Import ProxyInfo and ProxyType if you plan to use your own proxy
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\GeetestRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Basic example without a proxy
// CapMonster Cloud uses its own proxies automatically
// The second argument is the captcha_id of the page
$request = GeetestRequest::v4(
    'https://yourwebsite.com/page-with-geetest',
    'your-captcha-id',
    initParameters: ['riskType' => 'slide'],
);

// Example with your own proxy
// Uncomment this block if you want to use your own proxy
/*
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = GeetestRequest::v4(
    'https://yourwebsite.com/page-with-geetest',
    'your-captcha-id',
    initParameters: ['riskType' => 'slide'],
    proxy: $proxy,
    userAgent: 'userAgentPlaceholder',
);
*/

$solution = $client->solve($request);
print_r($solution);
