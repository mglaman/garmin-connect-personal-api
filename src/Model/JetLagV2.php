<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The JetLagV2DTO schema.
 *
 * Generated from the JetLagV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class JetLagV2
{
    public function __construct(
        /**
         * Name of the trip associated with jet lag, if applicable.
         *
         * @var string|null
         */
        public ?string $tripName = null,
    ) {
    }

    /**
     * Reads the model from decoded JSON.
     *
     * A value of the wrong type is read as null, so a change on Garmin's side
     * loses that value instead of failing the whole response.
     *
     * @param array<mixed> $data
     *   The decoded JSON object.
     */
    public static function fromArray(array $data): self
    {
        return new self(
            tripName: Hydrator::string($data, 'tripName'),
        );
    }
}
