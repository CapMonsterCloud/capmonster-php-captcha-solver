<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecognitionComplexImageTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecognitionComplexImageTaskRequest
// Exactly seven images: the word image, then grid cells 1-6 (left to right, top to bottom, the empty cell included)
$request = new RecognitionComplexImageTaskRequest(
    [
        'word_image_base64',
        'cell_1_base64',
        'cell_2_base64',
        'cell_3_base64',
        'cell_4_base64',
        'cell_5_base64',
        'cell_6_base64',
    ],
    'poizon_3x2',
);

$solution = $client->solve($request);
// The number of the grid cell (1-6) with the matching image
print_r($solution['answer']);
