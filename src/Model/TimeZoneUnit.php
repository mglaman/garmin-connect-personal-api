<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Time zone associated with the activity
 *
 * Generated from the TimeZoneUnitDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class TimeZoneUnit
{
    public function __construct(
        /**
         * Identifier of the time zone unit
         *
         * Example: 152.
         *
         * @var int|null
         */
        public ?int $unitId = null,
        /**
         * Key identifying the time zone unit, such as America/Chicago
         *
         * Example: 'America/Chicago'.
         *
         * @var string|null
         */
        public ?string $unitKey = null,
        /**
         * The IANA time zone identifier from the activity's local time, such
         * as America/Chicago
         *
         * Example: 'America/Chicago'.
         *
         * @var string|null
         */
        public ?string $timeZone = null,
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
            unitId: Hydrator::int($data, 'unitId'),
            unitKey: Hydrator::string($data, 'unitKey'),
            timeZone: Hydrator::string($data, 'timeZone'),
        );
    }
}
