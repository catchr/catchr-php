<?php

declare(strict_types=1);

namespace Catchr;

use CatchrGenerated as Api;

final readonly class Client
{
    private Api\Configuration $config;
    private \GuzzleHttp\Client $http;

    public function __construct(#[\SensitiveParameter] string $apiKey, string $baseUrl = 'https://api.catchr.io/v1')
    {
        $this->config = (new Api\Configuration())->setHost(rtrim($baseUrl, '/'))->setAccessToken($apiKey);
        $this->http = new \GuzzleHttp\Client(['allow_redirects' => false, 'timeout' => 30]);
    }

    /** @return list<array<string, mixed>>|string */
    public function query(Api\Model\Query|array $body): array|string
    {
        $api = new Api\Api\AnalyticsApi($this->http, $this->config);

        return $this->queryResponse($api->runQueryRequest($body));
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
    }
}
