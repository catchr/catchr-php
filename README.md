# Catchr PHP SDK

Private preview of the Catchr public API. Build from this checkout with `composer install`.
Use a company API key from the environment. Keep it out of source control.
The server must support public API v1.

~~~php
<?php
require 'vendor/autoload.php';

$client = new Catchr\Client(getenv('CATCHR_API_KEY'));
$result = $client->me();
echo json_encode($result, JSON_THROW_ON_ERROR);
~~~


Run `python3 verify.py` to build and exercise the client against a local test server.
No real credentials are required.

Generated from Catchr public OpenAPI 1.0.0 by Atome.
Submit changes to the generation templates there. The bundled contract SHA-256 is
`85815083242d3a2993222139309769730e4ddbf4e7dd6d7169f8289d765fd757`.
