<?php

declare(strict_types=1);

namespace Catchr;

use CatchrGenerated as Api;

trait QueryResponse
{
    /** @return list<array<string, mixed>>|string */
    private function queryResponse(\Psr\Http\Message\RequestInterface $request): array|string
    {
        $response = $this->http->send($request, ['http_errors' => false]);
        if (200 !== $response->getStatusCode()) {
            throw new Api\ApiException($response->getReasonPhrase(), $response->getStatusCode());
        }
        $content = (string) $response->getBody();

        return str_starts_with($response->getHeaderLine('Content-Type'), 'text/csv')
            ? $content : json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }


    public function listAccounts(?string $platform = null, ?string $scope = null, ?string $search = null, ?int $limit = null, ?string $cursor = null): Api\Model\AccountList
    {
        return (new Api\Api\AccountsApi($this->http, $this->config))->listAccounts($platform, $scope, $search, $limit, $cursor);
    }

    public function getAccount(string $platform, string $id): Api\Model\Account
    {
        return (new Api\Api\AccountsApi($this->http, $this->config))->getAccount($platform, $id);
    }

    public function createAdsAd(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->createAdsAd($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function updateAdsBudget(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->updateAdsBudget($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function createAdsCampaign(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->createAdsCampaign($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function enableAdsCampaign(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->enableAdsCampaign($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function getAdsCampaign(Api\Model\ActionRequest|array $body): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->getAdsCampaign($body);
    }

    public function listAdsCampaigns(Api\Model\ActionRequest|array $body): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->listAdsCampaigns($body);
    }

    public function pauseAdsCampaign(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->pauseAdsCampaign($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function updateAdsCampaign(Api\Model\ActionRequest|array $body, ?bool $stage = null): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->updateAdsCampaign($body, null === $stage ? null : ($stage ? "true" : "false"));
    }

    public function confirmAction(Api\Model\ActionStageReference|array $body): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->confirmAction($body);
    }

    public function getActionStatus(Api\Model\ActionStageReference|array $body): Api\Model\ActionResponse
    {
        return (new Api\Api\ActionsApi($this->http, $this->config))->getActionStatus($body);
    }

    public function listConnectors(?string $category = null, ?string $capability = null): Api\Model\ConnectorList
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->listConnectors($category, $capability);
    }

    public function getConnector(string $platform): Api\Model\Connector
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->getConnector($platform);
    }

    public function listConnectorActions(string $platform): Api\Model\ConnectorActions
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->listConnectorActions($platform);
    }

    public function getConnectorAction(string $platform, string $id): Api\Model\ConnectorAction
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->getConnectorAction($platform, $id);
    }

    public function getConnectorDestination(string $platform): Api\Model\ConnectorDestination
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->getConnectorDestination($platform);
    }

    public function listConnectorFields(string $platform, ?string $kind = null, ?string $search = null, ?string $group = null, ?string $origin = null, ?int $limit = null, ?string $cursor = null, ?string $source_id = null, ?string $account_id = null, ?array $options = null): Api\Model\ConnectorFields
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->listConnectorFields($platform, $kind, $search, $group, $origin, $limit, $cursor, $source_id, $account_id, $options);
    }

    public function getConnectorField(string $platform, string $id, ?string $source_id = null, ?string $account_id = null, ?array $options = null): Api\Model\ConnectorFieldDetail
    {
        return (new Api\Api\ConnectorsApi($this->http, $this->config))->getConnectorField($platform, $id, $source_id, $account_id, $options);
    }

    public function listDestinations(?string $platform = null, ?int $limit = null, ?string $cursor = null): Api\Model\DestinationList
    {
        return (new Api\Api\DestinationsApi($this->http, $this->config))->listDestinations($platform, $limit, $cursor);
    }

    public function getDestination(string $id): Api\Model\Destination
    {
        return (new Api\Api\DestinationsApi($this->http, $this->config))->getDestination($id);
    }

    public function me(): Api\Model\Me
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getIdentity();
    }

    public function usage(): Api\Model\Usage
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getUsage();
    }

    public function listSources(?string $platform = null, ?string $status = null, ?string $include = null, ?int $limit = null, ?string $cursor = null): Api\Model\SourceList
    {
        return (new Api\Api\SourcesApi($this->http, $this->config))->listSources($platform, $status, $include, $limit, $cursor);
    }

    public function getSource(string $id, ?string $include = null): Api\Model\Source
    {
        return (new Api\Api\SourcesApi($this->http, $this->config))->getSource($id, $include);
    }

    public function listSourceAccounts(string $id, ?string $scope = null, ?string $search = null, ?int $limit = null, ?string $cursor = null): Api\Model\AccountList
    {
        return (new Api\Api\SourcesApi($this->http, $this->config))->listSourceAccounts($id, $scope, $search, $limit, $cursor);
    }}

final readonly class Client
{
    use QueryResponse;

    public Analytics $analytics;
    private Api\Configuration $config;
    private \GuzzleHttp\Client $http;

    public function __construct(#[\SensitiveParameter] string $apiKey, string $baseUrl = 'https://api.catchr.io/v1')
    {
        $this->config = (new Api\Configuration())->setHost(rtrim($baseUrl, '/'))->setAccessToken($apiKey);
        $this->http = new \GuzzleHttp\Client(['allow_redirects' => false, 'timeout' => 30]);
        $this->analytics = new Analytics($this->http, $this->config);
    }

    /** @return list<array<string, mixed>>|string */
    public function unifiedQuery(Api\Model\UnifiedQuery|array $body): array|string
    {
        $api = new Api\Api\AnalyticsApi($this->http, $this->config);

        return $this->queryResponse($api->runUnifiedQueryRequest($body));
    }

    public function unifiedFields(Api\Model\UnifiedFields|array $body): Api\Model\UnifiedFieldList
    {
        return (new Api\Api\AnalyticsApi($this->http, $this->config))->listUnifiedFields($body);
    }


}

final readonly class Analytics
{
    use QueryResponse;

    public CustomFields $customFields;

    public function __construct(private \GuzzleHttp\Client $http, private Api\Configuration $config)
    {
        $this->customFields = new CustomFields($this);
    }

    /** @internal */
    public function send(string $method, string $path, ?array $body, array $headers, array $params): ?array
    {
        if (!str_starts_with($path, '/analytics/custom-fields')) {
            throw new \InvalidArgumentException('Invalid path');
        }
        $options = ['http_errors' => false, 'query' => $params, 'headers' => [
            'Authorization' => 'Bearer '.$this->config->getAccessToken(),
        ] + $headers];
        if (null !== $body) {
            $options['json'] = $body;
        }
        $response = $this->http->request($method, $this->config->getHost().$path, $options);
        if ($response->getStatusCode() >= 300) {
            throw new Api\ApiException($response->getReasonPhrase(), $response->getStatusCode());
        }
        return $response->getStatusCode() === 204 ? null : json_decode((string) $response->getBody(), true, 512, JSON_THROW_ON_ERROR);
    }

    /** @return list<array<string, mixed>>|string */
    public function query(Api\Model\Query|array $body): array|string
    {
        $api = new Api\Api\AnalyticsApi($this->http, $this->config);

        return $this->queryResponse($api->runQueryRequest($body));
    }

    /** @return list<array<string, mixed>>|string */
    private function queryResponse(\Psr\Http\Message\RequestInterface $request): array|string
    {
        $response = $this->http->send($request, ['http_errors' => false]);
        if (200 !== $response->getStatusCode()) {
            throw new Api\ApiException($response->getReasonPhrase(), $response->getStatusCode());
        }
        $content = (string) $response->getBody();

        return str_starts_with($response->getHeaderLine('Content-Type'), 'text/csv')
            ? $content : json_decode($content, true, 512, JSON_THROW_ON_ERROR);
    }

}

final readonly class CustomFields
{
    public Expressions $expressions;
    public Functions $functions;

    public function __construct(private Analytics $api)
    {
        $this->expressions = new Expressions($api);
        $this->functions = new Functions($api);
    }

    public function list(array $params = []): ?array
    {
        return $this->api->send('GET', '/analytics/custom-fields', null, [], $params);
    }

    public function create(array $body, string $idempotency_key): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields', $body, ['Idempotency-Key' => $idempotency_key], []);
    }

    public function get(string $id): ?array
    {
        return $this->api->send('GET', '/analytics/custom-fields/'.rawurlencode($id).'', null, [], []);
    }

    public function update(string $id, array $body): ?array
    {
        return $this->api->send('PUT', '/analytics/custom-fields/'.rawurlencode($id).'', $body, [], []);
    }

    public function delete(string $id, string $if_match): ?array
    {
        return $this->api->send('DELETE', '/analytics/custom-fields/'.rawurlencode($id).'', null, ['If-Match' => $if_match], []);
    }

    public function archive(string $id, array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/'.rawurlencode($id).'/archive', $body, [], []);
    }

    public function dependencies(string $id): ?array
    {
        return $this->api->send('GET', '/analytics/custom-fields/'.rawurlencode($id).'/dependencies', null, [], []);
    }

    public function unarchive(string $id, array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/'.rawurlencode($id).'/unarchive', $body, [], []);
    }
}

final readonly class Expressions
{
    public function __construct(private Analytics $api) {}

    public function format(array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/expressions/format', $body, [], []);
    }

    public function parse(array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/expressions/parse', $body, [], []);
    }

    public function preview(array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/expressions/preview', $body, [], []);
    }

    public function validate(array $body): ?array
    {
        return $this->api->send('POST', '/analytics/custom-fields/expressions/validate', $body, [], []);
    }
}

final readonly class Functions
{
    public function __construct(private Analytics $api) {}

    public function list(): ?array
    {
        return $this->api->send('GET', '/analytics/custom-fields/functions', null, [], []);
    }
}
