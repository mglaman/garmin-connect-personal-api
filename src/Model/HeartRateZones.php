<?php

declare(strict_types=1);

namespace Mglaman\GarminConnectPersonalApi\Model;

/**
 * Heart rate zone configuration for a sport.
 *
 * Generated from the HeartRateZonesDTO schema by bin/generate-models. Don't edit it
 * by hand.
 */
final readonly class HeartRateZones
{
    public function __construct(
        /**
         * Training method used to calculate the heart rate zones.
         *
         * One of: HR_MAX, LACTATE_THRESHOLD, HR_RESERVE, CUSTOM.
         *
         * @var string|null
         */
        public ?string $trainingMethod = null,
        /**
         * Resting heart rate used to calculate the zones.
         *
         * @var int|null
         */
        public ?int $restingHeartRateUsed = null,
        /**
         * Lactate threshold heart rate used to calculate the zones.
         *
         * @var int|null
         */
        public ?int $lactateThresholdHeartRateUsed = null,
        /**
         * Lower boundary of heart rate zone 1.
         *
         * @var int|null
         */
        public ?int $zone1Floor = null,
        /**
         * Lower boundary of heart rate zone 2.
         *
         * @var int|null
         */
        public ?int $zone2Floor = null,
        /**
         * Lower boundary of heart rate zone 3.
         *
         * @var int|null
         */
        public ?int $zone3Floor = null,
        /**
         * Lower boundary of heart rate zone 4.
         *
         * @var int|null
         */
        public ?int $zone4Floor = null,
        /**
         * Lower boundary of heart rate zone 5.
         *
         * @var int|null
         */
        public ?int $zone5Floor = null,
        /**
         * Maximum heart rate used to calculate the zones.
         *
         * @var int|null
         */
        public ?int $maxHeartRateUsed = null,
        /**
         * Indicates whether the resting heart rate is automatically updated.
         *
         * @var bool|null
         */
        public ?bool $restingHrAutoUpdateUsed = null,
        /**
         * Sport for which the heart rate zones are configured.
         *
         * One of: DEFAULT, RUNNING, CYCLING, SWIMMING, ROWING.
         *
         * @var string|null
         */
        public ?string $sport = null,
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
            trainingMethod: Hydrator::string($data, 'trainingMethod'),
            restingHeartRateUsed: Hydrator::int($data, 'restingHeartRateUsed'),
            lactateThresholdHeartRateUsed: Hydrator::int($data, 'lactateThresholdHeartRateUsed'),
            zone1Floor: Hydrator::int($data, 'zone1Floor'),
            zone2Floor: Hydrator::int($data, 'zone2Floor'),
            zone3Floor: Hydrator::int($data, 'zone3Floor'),
            zone4Floor: Hydrator::int($data, 'zone4Floor'),
            zone5Floor: Hydrator::int($data, 'zone5Floor'),
            maxHeartRateUsed: Hydrator::int($data, 'maxHeartRateUsed'),
            restingHrAutoUpdateUsed: Hydrator::bool($data, 'restingHrAutoUpdateUsed'),
            sport: Hydrator::string($data, 'sport'),
        );
    }
}
