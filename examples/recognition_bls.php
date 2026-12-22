<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecognitionComplexImageTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecognitionComplexImageTaskRequest
$request = new RecognitionComplexImageTaskRequest(
    [
        'your_image_1_base64',
        'your_image_2_base64',
        'your_image_3_base64',
        'your_image_4_base64',
        'your_image_5_base64',
        'your_image_6_base64',
        'your_image_7_base64',
        'your_image_8_base64',
        'your_image_9_base64',
    ],
    'bls_3x3',
    taskArgument: '123',
);

$solution = $client->solve($request);
print_r($solution);
