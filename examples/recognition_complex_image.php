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
        'background_base64',
        'ring_base64',
        'circle_base64',
    ],
    'oocl_rotate_double_new',
);

$solution = $client->solve($request);
print_r($solution);
