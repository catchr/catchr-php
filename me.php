<?php
require __DIR__.'/vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'), getenv('CATCHR_BASE_URL'));
try {
    echo json_encode(match ($argv[1] ?? 'me') {
        'usage' => $client->usage(),
        'me' => $client->me(),
        'listConnectors' => $client->listConnectors(category: "ads", capability: "source"),
        'getConnector' => $client->getConnector("facebook-ads"),
        'listConnectorActions' => $client->listConnectorActions("facebook-ads"),
        'getConnectorAction' => $client->getConnectorAction("facebook-ads", "unknown"),
        'getConnectorDestination' => $client->getConnectorDestination("big-query"),
        'listConnectorFields' => $client->listConnectorFields("amazon-ads", kind: "metric", limit: 2, options: ["report" => "SPONSORED_PRODUCTS"]),
        'getConnectorField' => $client->getConnectorField("shopify", "customer/city"),
        'sourceFields' => $client->listConnectorFields("shopify", source_id: '123', account_id: '456'),
        'sourceField' => $client->getConnectorField("shopify", "clicks", source_id: '123', account_id: '456'),
        'fieldOptions' => $client->listConnectorFields('facebook-ads', options: json_decode('{"attribution_window": ["1d_click", "1d_view"], "use_account_attribution_setting": false}', true)),
        'integerOption' => $client->listConnectorFields('ahrefs', options: ['result_limit' => 100]),
    }, JSON_THROW_ON_ERROR);
} catch (CatchrGenerated\ApiException $error) {
    fwrite(STDERR, (string) $error->getCode());
    exit(1);
}
