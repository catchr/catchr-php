<?php
require __DIR__.'/vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'), getenv('CATCHR_BASE_URL'));
try {
    echo json_encode(($argv[1] ?? '') === 'usage' ? $client->usage() : $client->me(), JSON_THROW_ON_ERROR);
} catch (CatchrGenerated\ApiException $error) {
    fwrite(STDERR, (string) $error->getCode());
    exit(1);
}
