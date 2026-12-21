<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecognitionComplexImageTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecognitionComplexImageTaskRequest
$request = new RecognitionComplexImageTaskRequest(
    ['your_image_base64'],
    'portugal_text_find_icon',
    taskArgument: 'Encontre o(a) avião.',
);

$solution = $client->solve($request);
print_r($solution);
