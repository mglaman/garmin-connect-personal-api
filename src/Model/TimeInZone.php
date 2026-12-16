<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * A summary of the time spent in a specific zone, including which
 * zone, the duration in ms spent in the zone, and the lower boundary
 * of the zone.
 *
 * Generated from the TimeInZoneDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class TimeInZone
{
    public function __construct(
        /**
         * Zone number.
         *
         * @var int|null
         */
        public ?int $zoneNumber = null,
        /**
         * Total time, in milliseconds, spent in this zone during the activity.
         *
         * @var int|null
         */
        public ?int $millisInZone = null,
        /**
         * Lower boundary value defining this zone.
         *
         * @var int|null
         */
        public ?int $zoneLowBoundary = null,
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
            zoneNumber: Hydrator::int($data, 'zoneNumber'),
            millisInZone: Hydrator::int($data, 'millisInZone'),
            zoneLowBoundary: Hydrator::int($data, 'zoneLowBoundary'),
        );
    }
}
