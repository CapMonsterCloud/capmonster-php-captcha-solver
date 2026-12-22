<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\FuncaptchaRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// FunCaptcha can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = new FuncaptchaRequest(
    'https://yourwebsite.com/page-with-funcaptcha',
    'your-website-public-key',
    $proxy,
    funcaptchaApiJsSubdomain: 'your-funcaptcha-api-subdomain',
    data: '{"blob":"your-blob-value"}',
    userAgent: 'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
