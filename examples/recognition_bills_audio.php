<?php

require 'vendor/autoload.php';

use CapMonsterCloud\CapMonsterClient;
use CapMonsterCloud\ClientOptions;
use CapMonsterCloud\Requests\RecognitionComplexImageTaskRequest;

// The API key is read from the CAPMONSTER_API_KEY environment variable
$client = new CapMonsterClient(new ClientOptions(getenv('CAPMONSTER_API_KEY')));

// Proxies are not used for RecognitionComplexImageTaskRequest
$request = new RecognitionComplexImageTaskRequest(
    ['your_audio_base64'],
    'bills_audio',
    payloadType: RecognitionComplexImageTaskRequest::PAYLOAD_AUDIO,
);

$solution = $client->solve($request);
print_r($solution);
