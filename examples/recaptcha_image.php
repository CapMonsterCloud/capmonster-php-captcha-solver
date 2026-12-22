<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecaptchaComplexImageTaskRequest;
use CapMonsterCloud\Requests\RecaptchaGrid;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecaptchaComplexImageTaskRequest
// Replace with your own values
$request = new RecaptchaComplexImageTaskRequest(
    RecaptchaGrid::Grid3x3,
    task: 'Select all squares with mountains or hills',
    imageUrls: ['your-image-url'],
    websiteUrl: 'https://yourwebsite.com/page-with-recaptcha',
);

$solution = $client->solve($request);
print_r($solution);
