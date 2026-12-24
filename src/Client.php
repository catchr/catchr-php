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

    public function me(): Api\Model\Me
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getIdentity();
    }

    public function usage(): Api\Model\Usage
    {
        return (new Api\Api\OrganizationApi($this->http, $this->config))->getUsage();
    }
}
