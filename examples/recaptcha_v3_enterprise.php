<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecaptchaV3EnterpriseRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecaptchaV3EnterpriseRequest
$request = new RecaptchaV3EnterpriseRequest(
    'https://yourwebsite.com/page-with-recaptcha',
    'your-website-key',
    minScore: 0.7,
    pageAction: 'your-page-action',
);

$solution = $client->solve($request);
print_r($solution);
