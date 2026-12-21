<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\TurnstileRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Cloudflare cf_clearance can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = TurnstileRequest::challengeCookie(
    'https://yourwebsite.com/page-with-cf-challenge',
    'your-website-key',
    htmlPageBase64: 'your_html_page_base64',
    userAgent: 'userAgentPlaceholder',
    proxy: $proxy,
);

$solution = $client->solve($request);
print_r($solution);
