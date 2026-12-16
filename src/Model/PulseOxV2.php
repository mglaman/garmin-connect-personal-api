<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Contains information about pulse oximetry. All values are given as
 * percentages 0 to 100.
 *
 * Generated from the PulseOxV2DTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class PulseOxV2
{
    public function __construct(
        /**
         * Average pulse ox value for the day.
         *
         * Example: 95.
         *
         * @var int|null
         */
        public ?int $avgValue = null,
        /**
         * Minimum pulse ox value for the day.
         *
         * Example: 90.
         *
         * @var int|null
         */
        public ?int $minValue = null,
        /**
         * Latest pulse ox value for the day.
         *
         * Example: 94.
         *
         * @var int|null
         */
        public ?int $latestValue = null,
        /**
         * UTC/GMT timestamp of the latest reading.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestTimestampGmt = null,
        /**
         * User's local timestamp of the latest reading.
         *
         * Format: date-time.
         *
         * @var string|null
         */
        public ?string $latestTimestampLocal = null,
        /**
         * Average monitoring environment altitude for the day. Given as meters
         * above mean sea level.
         *
         * Example: 327.
         *
         * @var float|null
         */
        public ?float $avgAltitudeInMeters = null,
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
            avgValue: Hydrator::int($data, 'avgValue'),
            minValue: Hydrator::int($data, 'minValue'),
            latestValue: Hydrator::int($data, 'latestValue'),
            latestTimestampGmt: Hydrator::string($data, 'latestTimestampGmt'),
            latestTimestampLocal: Hydrator::string($data, 'latestTimestampLocal'),
            avgAltitudeInMeters: Hydrator::float($data, 'avgAltitudeInMeters'),
        );
    }
}
