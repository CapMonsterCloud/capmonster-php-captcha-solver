<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\HuntCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// HUNT can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = HuntCustomTaskRequest::byToken(
    'https://yourwebsite.com/page-with-hunt',
    'https://example.com/hd-api/external/apps/<app-hash>/api.js',
    'your-site-meta-token',
    $proxy,
    'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
