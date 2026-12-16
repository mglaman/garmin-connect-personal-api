<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * The BabyMovementDTO schema.
 *
 * Generated from the BabyMovementDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class BabyMovement
{
    public function __construct(
        /**
         * The number of movements counted during this entry.
         *
         * @var int|null
         */
        public ?int $count = null,
        /**
         * The duration, in seconds, over which the movements were counted.
         *
         * @var int|null
         */
        public ?int $duration = null,
        /**
         * The type of movement logged (e.g. kicks, general, hiccups).
         *
         * @var string|null
         */
        public ?string $movementType = null,
        /**
         * @var ConnectTimestamp|null
         */
        public ?ConnectTimestamp $startTimestamp = null,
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
            count: Hydrator::int($data, 'count'),
            duration: Hydrator::int($data, 'duration'),
            movementType: Hydrator::string($data, 'movementType'),
            startTimestamp: Hydrator::object($data, 'startTimestamp', ConnectTimestamp::fromArray(...)),
        );
    }
}
