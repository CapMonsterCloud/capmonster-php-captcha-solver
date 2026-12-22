<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\ProtonCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proton Captcha can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = new ProtonCustomTaskRequest(
    'https://yourwebsite.com/page-with-proton',
    humanVerificationToken: 'your-verification-token',
    pageAction: ProtonCustomTaskRequest::ACTION_LOGIN,
    proxy: $proxy,
    userAgent: 'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
