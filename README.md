# Smithy PHP Protocol

Converts Smithy operations and shapes to HTTP requests and responses. Requires
PHP 8.2 or later.

## Installation

```shell
composer require smithy/protocol
```

## Protocol Contract

`ClientProtocolInterface` defines the request and response boundary:

```php
$request = $protocol->serializeRequest(
    $operation,
    $input,
);

$request = $protocol->setServiceEndpoint(
    $request,
    $endpoint,
);

$output = $protocol->deserializeResponse(
    $operation,
    $response,
);
```

Clients serialize an operation-relative request once before the retry loop.
Each request attempt resolves and binds its service endpoint before signing.
Protocols declare their request/response message exchange so configuration
can reject an incompatible transport before execution. HTTP protocols use
`HttpTransportRequest` and `HttpTransportResponse`, whose payloads remain
PSR-7 messages at the HTTP boundary.

Operations supply input, output, error, and HTTP metadata through runtime
schemas. Protocol implementations use codecs for body encoding.

## HTTP Bindings

`AbstractHttpBindingClientProtocol` handles Smithy HTTP binding traits. It composes:

- `HttpBindingSerializer` for URI labels, queries, headers, payloads, and
  document bodies
- `HttpBindingDeserializer` for response headers, status codes, payloads, and
  document bodies
- `HttpErrorDeserializer` for modeled and unmodeled service errors

Schema extension providers precompute operation and structure binding data.
Each request reads the precomputed binding routes.

## RPC v2 CBOR

`RpcV2CborClientProtocol` implements the public `smithy.protocols#rpcv2Cbor`
protocol using the CBOR codec.

```php
use Smithy\Protocol\RpcV2\RpcV2CborClientProtocol;

$protocol = new RpcV2CborClientProtocol($service);
```

Every protocol class takes the `ServiceInterface` it serves as its first
constructor argument. A client config selects a protocol by class name and
builds it from the service, so callers pass `RpcV2CborClientProtocol::class`
instead of building the protocol:

```php
$config = new ClientConfig(
    transport: $transport,
    endpoint: $endpoint,
    protocol: RpcV2CborClientProtocol::class
);
```

## RPC v2 JSON

`RpcV2JsonClientProtocol` implements the public `smithy.protocols#rpcv2Json`
protocol using the JSON codec.

```php
use Smithy\Protocol\RpcV2\RpcV2JsonClientProtocol;

$protocol = new RpcV2JsonClientProtocol($service);
```

## Component Boundaries

Codecs own body formats such as JSON, XML, and CBOR. The HTTP package owns
messages and transfer behavior. This package owns operation framing, HTTP
member routing, and response interpretation.

## Dependencies

This package depends on `smithy/codec`, `smithy/core`, `smithy/http`, and
`psr/http-message`.

The AWS protocols (`Smithy\Protocol\Aws`) live in `smithy/protocol-aws`.

## Design

See [Protocol Design](https://github.com/smithy-lang/smithy-php/blob/main/docs/design/protocol/protocol-design.md).

## Contributing

Run the component tests from the monorepo root:

```shell
vendor/bin/phpunit tests/Protocol
```
