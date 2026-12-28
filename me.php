<?php
require __DIR__.'/vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'), getenv('CATCHR_BASE_URL'));
try {
    echo json_encode(match ($argv[1] ?? 'me') {
        'usage' => $client->usage(),
        'me' => $client->me(),
        'listAccounts' => $client->listAccounts(scope: "available", platform: "facebook-ads"),
        'getAccount' => $client->getAccount("facebook-ads", "act_111"),
        'query_json' => $client->query(json_decode('{"platform": "facebook-ads", "accounts": [{"id": "act_111", "source_id": "1"}], "date": "LAST_7_DAYS", "fields": ["campaign_name", "clicks"], "filters": [{"field": "clicks", "type": "greater_than", "value": 0}], "format": "json"}', true, 512, JSON_THROW_ON_ERROR)),
        'query_csv' => $client->query(json_decode('{"platform": "facebook-ads", "accounts": [{"id": "act_111", "source_id": "1"}], "date": "LAST_7_DAYS", "fields": ["campaign_name", "clicks"], "filters": [{"field": "clicks", "type": "greater_than", "value": 0}], "format": "csv"}', true, 512, JSON_THROW_ON_ERROR)),
        'unified_fields' => $client->unifiedFields(json_decode('{"accounts": [{"id": "1234567890", "source_id": "2"}, {"id": "act_111", "source_id": "1"}]}', true, 512, JSON_THROW_ON_ERROR)),
        'unified_query_json' => $client->unifiedQuery(json_decode('{"accounts": [{"id": "1234567890", "source_id": "2"}, {"id": "act_111", "source_id": "1"}], "date": "LAST_7_DAYS", "fields": ["cost_per_click"], "format": "json"}', true, 512, JSON_THROW_ON_ERROR)),
        'unified_query_csv' => $client->unifiedQuery(json_decode('{"accounts": [{"id": "1234567890", "source_id": "2"}, {"id": "act_111", "source_id": "1"}], "date": "LAST_7_DAYS", "fields": ["cost_per_click"], "format": "csv"}', true, 512, JSON_THROW_ON_ERROR)),
        'listConnectors' => $client->listConnectors(category: "ads", capability: "source"),
        'getConnector' => $client->getConnector("facebook-ads"),
        'listConnectorActions' => $client->listConnectorActions("facebook-ads"),
        'getConnectorAction' => $client->getConnectorAction("facebook-ads", "unknown"),
        'getConnectorDestination' => $client->getConnectorDestination("big-query"),
        'listConnectorFields' => $client->listConnectorFields("amazon-ads", kind: "metric", limit: 2, options: ["report" => "SPONSORED_PRODUCTS"]),
        'getConnectorField' => $client->getConnectorField("shopify", "customer/city"),
        'listDestinations' => $client->listDestinations(platform: "big-query"),
        'getDestination' => $client->getDestination("1"),
        'listSources' => $client->listSources(include: "accounts"),
        'getSource' => $client->getSource("1", include: "accounts"),
        'listSourceAccounts' => $client->listSourceAccounts("1", scope: "inactive"),
        'sourceFields' => $client->listConnectorFields("shopify", source_id: '123', account_id: '456'),
        'sourceField' => $client->getConnectorField("shopify", "clicks", source_id: '123', account_id: '456'),
        'fieldOptions' => $client->listConnectorFields('facebook-ads', options: json_decode('{"attribution_window": ["1d_click", "1d_view"], "use_account_attribution_setting": false}', true)),
        'integerOption' => $client->listConnectorFields('ahrefs', options: ['result_limit' => 100]),
    }, JSON_THROW_ON_ERROR);
} catch (CatchrGenerated\ApiException $error) {
    fwrite(STDERR, (string) $error->getCode());
    exit(1);
}
