# Catchr PHP SDK

Private preview of the Catchr public API. Build from this checkout with `composer install`.

## Discover connectors, inspect inventory and check organization usage

Supply `CATCHR_API_KEY` through your environment or secret manager. Keep the key
out of source control and browser code. Use a server with Catchr public API v1
enabled. Run each example separately. The lookup for an unknown action
demonstrates HTTP 404.

### GET /v1/accounts – List accounts across sources grouped by platform and account ID

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listAccounts(scope: "available", platform: "facebook-ads");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/accounts/{platform}/{id} – Get one account and its source activations

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getAccount("facebook-ads", "act_111");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors – List available connectors

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listConnectors(category: "ads", capability: "source");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform} – Describe the capabilities and options of a connector

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getConnector("facebook-ads");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform}/actions – List supported actions

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listConnectorActions("facebook-ads");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform}/actions/{id} – Describe an available action

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getConnectorAction("facebook-ads", "unknown");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform}/destination – Describe destination job options

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getConnectorDestination("big-query");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform}/source/fields – Search fields for a connector, report or connected account

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listConnectorFields("amazon-ads", kind: "metric", limit: 2, options: ["report" => "SPONSORED_PRODUCTS"]);
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/connectors/{platform}/source/fields/{id} – Describe one field for the selected context

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getConnectorField("shopify", "customer/city");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/destinations – List configured export destinations

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listDestinations(platform: "big-query");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/destinations/{id} – Inspect a destination and its public settings

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getDestination("1");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/me – Identify the organization associated with the API key

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->me();
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/usage – Get organization usage and limits for the last 30 days

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->usage();
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### POST /v1/query – Query one or more accounts as JSON or CSV

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->query(json_decode('{"platform": "facebook-ads", "accounts": [{"id": "act_111", "source_id": "1"}], "date": "LAST_7_DAYS", "fields": ["campaign_name", "clicks"], "filters": [{"field": "clicks", "type": "greater_than", "value": 0}], "format": "json"}', true, 512, JSON_THROW_ON_ERROR));
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/sources – List configured sources and account counts

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listSources(include: "accounts");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/sources/{id} – Inspect a configured source

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->getSource("1", include: "accounts");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

### GET /v1/sources/{id}/accounts – List accounts with activation relative to one source

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->listSourceAccounts("1", scope: "inactive");
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~

The identity response contains an organization with a string ID and a name.

~~~json
{"organization":{"id":"12345","name":"Acme Agency"}}
~~~

The usage response covers the rolling last 30 days. Each summary contains `used`
and `limit` for platforms and accounts. A null limit means unlimited capacity.
Identify an account by its platform and ID. See `usage.json` for a complete example.

If you receive HTTP 401, check that the key is current. Replace it if someone
regenerated the company key. If the organization is unexpected, check which
company supplied your key before making further requests.

## Verify the checkout

Run `python3 verify.py` to build and exercise the client against a local test server.
No real credentials are required.

Generated from Catchr public OpenAPI 1.0.0 by Atome.
Submit changes to the generation templates there. The bundled contract SHA-256 is
`0a8e0bb0e5edfaacc60b8b041e420fdc4ed4e544794ce0d5e5e7e0a3640b959d`.
