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

    public function me(): Api\Model\Me
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getIdentity();
    }

    public function usage(): Api\Model\Usage
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getUsage();
    }
}
