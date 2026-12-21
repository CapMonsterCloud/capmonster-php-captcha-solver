<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
// Import ProxyInfo and ProxyType if you plan to use your own proxy
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\AmazonWafRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Basic example without a proxy
// CapMonster Cloud uses its own proxies automatically
$request = AmazonWafRequest::challengeAndCaptcha(
    'https://yourwebsite.com/page-with-aws-waf',
    'your-challenge-script-url',
    'your-website-key',
    'your-context',
    'your-iv',
    'your-captcha-script-url',
    // false - get ExistingToken and CaptchaVoucher
    // true - get Cookies
    cookieSolution: false,
);

// Example with your own proxy
// Uncomment this block if you want to use your own proxy
/*
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = AmazonWafRequest::challengeAndCaptcha(
    'https://yourwebsite.com/page-with-aws-waf',
    'your-challenge-script-url',
    'your-website-key',
    'your-context',
    'your-iv',
    'your-captcha-script-url',
    proxy: $proxy,
    cookieSolution: false,
);
*/

$solution = $client->solve($request);
print_r($solution);
