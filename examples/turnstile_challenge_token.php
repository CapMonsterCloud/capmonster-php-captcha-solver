<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
// Import ProxyInfo and ProxyType if you plan to use your own proxy
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\TurnstileRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Basic example without a proxy
// CapMonster Cloud uses its own proxies automatically
$request = TurnstileRequest::challengeToken(
    'https://yourwebsite.com/page-with-cf-challenge',
    'your-website-key',
    pageAction: 'managed',
    userAgent: 'userAgentPlaceholder',
    data: 'your-data',
    pageData: 'your-page-data',
    // Optional: base64 of the <script> tag that sets window._cf_chl_opt
    chlOptScript: 'base64-of-script-tag',
);

// Example with your own proxy
// Uncomment this block if you want to use your own proxy
/*
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = TurnstileRequest::challengeToken(
    'https://yourwebsite.com/page-with-cf-challenge',
    'your-website-key',
    pageAction: 'managed',
    userAgent: 'userAgentPlaceholder',
    data: 'your-data',
    pageData: 'your-page-data',
    // Optional: base64 of the <script> tag that sets window._cf_chl_opt
    chlOptScript: 'base64-of-script-tag',
    proxy: $proxy,
);
*/

$solution = $client->solve($request);
print_r($solution);
