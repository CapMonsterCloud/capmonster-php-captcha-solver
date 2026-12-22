<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\ImageToTextRequest;
// Import TextModule if you need a specific module
use CapMonsterCloud\Requests\TextModule;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for ImageToTextRequest
$request = new ImageToTextRequest(
    'your_image_base64',

    // Add optional parameters if needed
    capMonsterModule: TextModule::YANDEX,
    recognizingThreshold: 80,
    case: true,
    numeric: false,
    math: false,
);

$solution = $client->solve($request);
print_r($solution);
