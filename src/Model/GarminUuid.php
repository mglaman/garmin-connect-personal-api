<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The GarminUUID schema.
 *
 * Generated from the GarminUUID schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class GarminUuid
{
    public function __construct(
        /**
         * @var int|null
         */
        public ?int $leastSignificantBits = null,
        /**
         * @var int|null
         */
        public ?int $mostSignificantBits = null,
        /**
         * Format: uuid.
         *
         * @var string|null
         */
        public ?string $baseUUID = null,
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
            leastSignificantBits: Hydrator::int($data, 'leastSignificantBits'),
            mostSignificantBits: Hydrator::int($data, 'mostSignificantBits'),
            baseUUID: Hydrator::string($data, 'baseUUID'),
        );
    }
}
