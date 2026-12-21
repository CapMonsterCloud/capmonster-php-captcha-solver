<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\ProxyInfo;
use CapMonsterCloud\ProxyType;
use CapMonsterCloud\Requests\ImpervaCustomTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Imperva (Incapsula) can only be solved with your own proxy
$proxy = new ProxyInfo(ProxyType::Http, '123.45.67.89', 8080, 'username', 'password');

$request = new ImpervaCustomTaskRequest(
    'https://yourwebsite.com/page-with-imperva',
    '_Incapsula_Resource?SWJIYLWA=1234567890abcdef1234567890abcdef',
    'incap_ses_1234_5678901=testSessionValue1234567890abcdef==; visid_incap_5678901=testVisitorValue1234567890abcdef==;',
    $proxy,
);

$solution = $client->solve($request);
print_r($solution);
