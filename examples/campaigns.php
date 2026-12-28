<?php
require __DIR__.'/../vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'), getenv('CATCHR_BASE_URL') ?: 'https://api.catchr.io/v1');
$query = json_decode(file_get_contents(__DIR__.'/../query.json'), true, 512, JSON_THROW_ON_ERROR);
echo json_encode($client->analytics->query($query), JSON_THROW_ON_ERROR);
