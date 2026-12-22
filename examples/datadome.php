<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\DataDomeCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// DataDome can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = new DataDomeCustomTaskRequest(
    'https://yourwebsite.com/page-with-datadome',
    'your-captcha-url',
    'your-datadome-cookie',
    $proxy,
    DataDomeCustomTaskRequest::VERSION_NEW,
    'userAgentPlaceholder',
);

$solution = $client->solve($request);
print_r($solution);
