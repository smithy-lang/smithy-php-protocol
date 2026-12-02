<?php

/*
 * Copyright Amazon.com, Inc. or its affiliates. All Rights Reserved.
 * SPDX-License-Identifier: Apache-2.0
 */

declare(strict_types=1);

namespace Smithy\Protocol\RpcV2;

use Smithy\Codec\Cbor\CborCodec;
use Smithy\Codec\Cbor\CborCodecSettings;
use Smithy\Core\Serde\TimestampFormat;
use Smithy\Core\Shape\ServiceInterface;
use Smithy\Protocol\HttpErrorDeserializer;

/**
 * Smithy `rpcv2Cbor` protocol.
 *
 * Uses the shared RPC v2 request/response framing from
 * {@see AbstractRpcV2ClientProtocol} and plugs in the CBOR codec plus the wire
 * identifiers required by the public Smithy specification.
 */
class RpcV2CborClientProtocol extends AbstractRpcV2ClientProtocol
{
    public const ID = 'smithy.protocols#rpcv2Cbor';

    /**
     * @var string Smithy-Protocol header value for RPC v2 CBOR.
     */
    protected static string $protocolHeaderValue = 'rpc-v2-cbor';
    /**
     * @var string Buffered RPC v2 CBOR media type.
     */
    protected static string $mediaType = 'application/cbor';

    /**
     * Create an RPC v2 CBOR protocol for `$service`.
     *
     * @param HttpErrorDeserializer|null $errorDeserializer Replaces the
     *     default {@see RpcV2ErrorDeserializer}. Build it with
     *     {@see createCodec()} so it reads the same CBOR settings.
     */
    public function __construct(
        protected readonly ServiceInterface $service,
        ?HttpErrorDeserializer $errorDeserializer = null
    )
    {
        $codec = static::createCodec();

        parent::__construct(
            $codec,
            $errorDeserializer
                ?? new RpcV2ErrorDeserializer(
                    $codec,
                    static::$protocolHeaderValue
                )
        );
    }

    /**
     * Create the CBOR codec this protocol serializes with.
     */
    protected static function createCodec(): CborCodec
    {
        return new CborCodec(new CborCodecSettings(
            defaultTimestampFormat: TimestampFormat::EpochSeconds,
            honorTimestampFormatTrait: false
        ));
    }

    /**
     * Return the Smithy protocol trait shape ID.
     */
    public function getId(): string
    {
        return self::ID;
    }
}
